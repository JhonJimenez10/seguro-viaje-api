<?php

namespace App\Providers;

use App\Services\Countries\CountriesApiService;
use App\Services\Countries\CountriesDevService;
use App\Services\Pricing\PricingCalculator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CountriesApiService::class, CountriesDevService::class);

        $this->app->singleton(PricingCalculator::class, function () {
            return PricingCalculator::fromConfig();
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