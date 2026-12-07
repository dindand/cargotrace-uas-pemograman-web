<?php

namespace App\Providers;

use App\Services\ExternalApiService;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view) {
            try {
                $api = app(ExternalApiService::class);
                $weather = $api->getWeather(1.2644, 103.8400);
                $currency = $api->getExchangeRates('USD');
                $view->with([
                    'headerTemp' => round($weather['temperature'] ?? 28),
                    'headerIdrRate' => $currency['rates']['IDR'] ?? 16602,
                ]);
            } catch (\Throwable $e) {
                $view->with([
                    'headerTemp' => 28,
                    'headerIdrRate' => 16602,
                ]);
            }
        });
    }
}
