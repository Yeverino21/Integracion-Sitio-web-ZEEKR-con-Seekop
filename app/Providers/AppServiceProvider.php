<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\LecumberriApiService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LecumberriApiService::class, function ($app) {
            return new LecumberriApiService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
