<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Forzar HTTPS y la URL correcta en Codespaces
        if (app()->environment('local')) {
            $appUrl = config('app.url');

            if (str_contains($appUrl, 'github.dev')) {
                URL::forceScheme('https');
                URL::forceRootUrl($appUrl);
            }
        }
    }
}
