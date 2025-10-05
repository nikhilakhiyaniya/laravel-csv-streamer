<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\CsvStreamer;

use NikhilAkhiyaniya\CsvStreamer\Exceptions\CsvStreamException;

final class CsvWriter
{
    /** @var resource */
    private $handle;

    public function __construct(
        $handle,
        private readonly string $delimiter = ',',
        private readonly string $enclosure = '"',
        private readonly bool $sanitizeFormulas = true,
    ) {
        if (!is_resource($handle)) {
            throw CsvStreamException::unwritable('stream');
        }
        $this->handle = $handle;
    }

    public static function toFile(
        string $path,
        string $delimiter = ',',
        string $enclosure = '"',
        bool $sanitizeFormulas = true
    ): self {
        $handle = @fopen($path, 'wb');
        if ($handle === false) {
            throw CsvStreamException::unwritable($path);
        }
        return new self($handle, $delimiter, $enclosure, $sanitizeFormulas);
    }

    /** @param list<scalar|null> $row */
    public function writeRow(array $row): void
    {
        $prepared = array_map(function ($cell): string {
            $str = (string) ($cell ?? '');
            if ($this->sanitizeFormulas && $str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) {
                return "'" . $str;
            }
            return $str;
        }, $row);

        fputcsv($this->handle, $prepared, $this->delimiter, $this->enclosure, '');
    }

    /** @param iterable<int, list<scalar|null>> $rows */
    public function writeAll(iterable $rows): int
    {
        $count = 0;
        foreach ($rows as $row) {
            $this->writeRow($row);
            $count++;
        }
        return $count;
    }

    public function close(): void
    {
        if (is_resource($this->handle)) {
            fclose($this->handle);
        }
    }
}
