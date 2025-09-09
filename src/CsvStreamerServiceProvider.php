<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\CsvStreamer;

use Illuminate\Support\ServiceProvider;

class CsvStreamerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/csv-streamer.php', 'csv-streamer');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/csv-streamer.php' => $this->app->configPath('csv-streamer.php'),
            ], 'csv-streamer-config');
        }
    }
}
