<?php

namespace App\Providers;

use App\Mail\BrevoTransport;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useBootstrapFive();

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Mail::extend('brevo', function (array $config = []) {
            return new BrevoTransport((string) ($config['api_key'] ?? env('BREVO_API_KEY', '')));
        });
    }
}
