<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Carbon;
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
    public function boot(UrlGenerator $url): void
    {
        // Render terminates TLS at its proxy, so Laravel would otherwise build http:// URLs.
        if (config('app.env') === 'production') {
            $url->forceScheme('https');
        }

        // The UI uses Bootstrap, so render pagination with Bootstrap 5 markup (default is Tailwind).
        Paginator::useBootstrapFive();

        // Month and day names in Spanish for dates shown in the UI.
        Carbon::setLocale('es');
    }
}
