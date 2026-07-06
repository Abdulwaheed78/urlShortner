<?php

namespace App\Providers;

use App\Contracts\UrlRepositoryInterface;
use App\Repositories\EloquentUrlRepository;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UrlRepositoryInterface::class, EloquentUrlRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('auth', function (Request $request): array {
            return [Limit::perMinute(10)->by($request->ip())];
        });

        RateLimiter::for('redirect', function (Request $request): array {
            return [Limit::perMinute(120)->by($request->ip())];
        });
    }
}
