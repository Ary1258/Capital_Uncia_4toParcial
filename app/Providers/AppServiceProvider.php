<?php

namespace App\Providers;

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
        // Behind Render's reverse proxy all public traffic is HTTPS. Forcing the
        // scheme keeps generated URLs (assets, redirects, forms) on https and
        // avoids mixed-content blocking of CSS/JS.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
