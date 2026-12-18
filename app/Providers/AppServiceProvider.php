<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paksa HTTPS jika request diakses melalui Ngrok atau proxy HTTPS
        if (! $this->app->runningInConsole()) {
            $host = request()->server('HTTP_HOST', '');
            if (
                request()->server('HTTP_X_FORWARDED_PROTO') === 'https' ||
                str_contains($host, 'ngrok') ||
                (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
            ) {
                URL::forceScheme('https');
            }
        }
    }
}
