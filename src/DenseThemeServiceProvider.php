<?php

namespace Iperamuna\FilamentDenseTheme;

use Illuminate\Support\ServiceProvider;

class DenseThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../resources/css' => resource_path('css/vendor/dense-theme'),
        ], 'filament-dense-theme-assets');
    }
}
