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
        // Vercel menerminasi HTTPS di edge, jadi paksa skema URL agar tidak mixed content.
        if (env('VERCEL') && ! $this->app->runningInConsole()) {
            URL::forceScheme('https');
        }
    }
}
