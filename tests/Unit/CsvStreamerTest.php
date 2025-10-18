<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\CsvStreamer\Tests\Unit;

use NikhilAkhiyaniya\CsvStreamer\ChunkedExporter;
use NikhilAkhiyaniya\CsvStreamer\CsvReader;
use NikhilAkhiyaniya\CsvStreamer\CsvWriter;
use PHPUnit\Framework\TestCase;

class CsvStreamerTest extends TestCase
{
    public function test_streams_csv_with_bom_stripping_and_formula_neutralization(): void
    {
        $path = sys_get_temp_dir() . '/csv_streamer_test_' . uniqid() . '.csv';

        $writer = CsvWriter::toFile($path, sanitizeFormulas: true);
        $exporter = new ChunkedExporter();
        $count = $exporter->export(
            $writer,
            ['name', 'note'],
            [
                ['name' => 'Nikhil', 'note' => '=CMD|calc'],
                ['name' => 'Asha', 'note' => 'Normal'],
            ],
            fn (array $row): array => [$row['name'], $row['note']]
        );
        $writer->close();

        $this->assertSame(2, $count);

        $reader = new CsvReader();
        $rows = iterator_to_array($reader->rows($path, hasHeader: true));
        @unlink($path);

        $this->assertCount(2, $rows);
        $this->assertSame("'=CMD|calc", $rows[0]['note']);
        $this->assertSame('Asha', $rows[1]['name']);
    }
}
