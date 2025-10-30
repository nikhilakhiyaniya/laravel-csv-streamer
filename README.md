# Laravel CSV Streamer

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4.svg)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-10.x%20%7C%2011.x%20%7C%2012.x-FF2D20.svg)](https://laravel.com/)

Constant-memory Generator-based CSV reader and formula-injection-safe streaming exporter for large Laravel datasets.

## Key Architectural Highlights

- **Constant Memory Usage:** Uses PHP `Generator` pipelines so 100k+ row exports and imports never exhaust RAM.
- **CSV Formula Injection Guard:** Neutralizes leading `=`, `+`, `-`, `@` payloads in exported cells.
- **UTF-8 BOM Handling:** Automatically strips BOM headers on incoming Excel-generated CSV files.
- **Chunked Progress Hooks:** Reports row progress cleanly during large background exports.

## Architecture & Lifecycle Workflow

```mermaid
flowchart LR
    A["Database Cursor / Iterable"] --> B["ChunkedExporter"]
    B --> C["Row Mapper"]
    C --> D["Formula Sanitizer"]
    D --> E["CsvWriter Stream (O(1) RAM)"]
```

## Installation & Setup

```bash
composer require nikhilakhiyaniya/laravel-csv-streamer
```

Publish the package configuration:

```bash
php artisan vendor:publish --tag="csv-streamer-config"
```

## Quick Start

```php
use NikhilAkhiyaniya\CsvStreamer\{ChunkedExporter, CsvWriter};

$writer = CsvWriter::toFile(storage_path('app/users.csv'));
(new ChunkedExporter())->export(
    $writer,
    ['ID', 'Email'],
    User::query()->cursor(),
    fn (User $u) => [$u->id, $u->email]
);
$writer->close();
```

## Testing

```bash
composer test
```

## Security & Contributing

If you discover a security vulnerability, please email `nikhilakhiyaniya@gmail.com` instead of using the public issue tracker. Pull requests with unit tests are welcome.

## License

The MIT License (MIT). Please see [LICENSE](LICENSE) for more information.
