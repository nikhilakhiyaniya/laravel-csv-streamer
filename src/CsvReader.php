<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\CsvStreamer;

use Generator;
use NikhilAkhiyaniya\CsvStreamer\Exceptions\CsvStreamException;

final class CsvReader
{
    public function __construct(
        private readonly string $delimiter = ',',
        private readonly string $enclosure = '"',
    ) {
    }

    /**
     * Stream rows lazily in constant memory using PHP Generators.
     *
     * @return Generator<int, array<int|string, string>>
     */
    public function rows(string $path, bool $hasHeader = true): Generator
    {
        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            throw CsvStreamException::unreadable($path);
        }

        try {
            $headers = null;
            $lineIndex = 0;

            while (($row = fgetcsv($handle, 0, $this->delimiter, $this->enclosure, '')) !== false) {
                if ($row === [null] || $row === []) {
                    continue;
                }

                if ($lineIndex === 0) {
                    $row[0] = $this->stripUtf8Bom((string) $row[0]);
                }
                $lineIndex++;

                if ($hasHeader && $headers === null) {
                    $headers = array_map(static fn (mixed $h): string => trim((string) $h), $row);
                    continue;
                }

                if ($headers !== null) {
                    $assoc = [];
                    foreach ($headers as $idx => $key) {
                        $assoc[$key] = (string) ($row[$idx] ?? '');
                    }
                    yield $assoc;
                } else {
                    yield array_map(static fn (mixed $v): string => (string) $v, $row);
                }
            }
        } finally {
            fclose($handle);
        }
    }

    private function stripUtf8Bom(string $value): string
    {
        return str_starts_with($value, "ï»¿") ? substr($value, 3) : $value;
    }
}
