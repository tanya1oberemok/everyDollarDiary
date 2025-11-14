<?php

namespace App\Providers;

use App\Services\TrustpilotParser\TrustpilotParserInterface;
use App\Services\TrustpilotParser\TrustpilotParserService;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TrustpilotParserInterface::class, TrustpilotParserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
