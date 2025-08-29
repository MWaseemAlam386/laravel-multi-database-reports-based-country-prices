<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\SGReportFetcher;
use App\Services\MXReportFetcher;
use App\Services\ReportFetcherInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         // Bind ReportFetcherInterface to the correct implementation
         $this->app->bind(ReportFetcherInterface::class, function ($app) {
            $country = request()->route('database');  // Assume you pass database as a route parameter

            if ($country === 'mysql_sg') {
                return new SGReportFetcher();
            } elseif ($country === 'mysql_mx') {
                return new MXReportFetcher();
            }

            // Default to SG if no match
            return new SGReportFetcher();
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
