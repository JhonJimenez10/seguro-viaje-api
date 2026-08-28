<?php

namespace App\Providers;

use App\Services\Countries\CountriesApiService;
use App\Services\Countries\CountriesDevService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Le decimos al Service Container
        $this->app->bind(CountriesApiService::class, CountriesDevService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}