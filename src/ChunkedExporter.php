<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\CsvStreamer;

final class ChunkedExporter
{
    /**
     * @param list<string> $headers
     * @param iterable<mixed> $records
     * @param callable(mixed): list<scalar|null> $mapper
     */
    public function export(
        CsvWriter $writer,
        array $headers,
        iterable $records,
        callable $mapper,
        ?callable $onProgress = null
    ): int {
        $writer->writeRow($headers);
        $count = 0;

        foreach ($records as $record) {
            $writer->writeRow($mapper($record));
            $count++;
            if ($onProgress !== null && $count % 1000 === 0) {
                $onProgress($count);
            }
        }

        return $count;
    }
}
