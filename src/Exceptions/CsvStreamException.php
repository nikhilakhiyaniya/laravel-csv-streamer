<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\CsvStreamer\Exceptions;

use RuntimeException;

class CsvStreamException extends RuntimeException
{
    public static function unreadable(string $path): self
    {
        return new self("Unable to open CSV file for reading: [{$path}].");
    }

    public static function unwritable(string $path): self
    {
        return new self("Unable to open CSV target for writing: [{$path}].");
    }
}
