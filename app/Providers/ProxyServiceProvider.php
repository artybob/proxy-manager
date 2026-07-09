<?php

namespace App\Providers;

use App\Repositories\ProxyRepository;
use App\Services\ProxyService;
use Illuminate\Support\ServiceProvider;

class ProxyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ProxyRepository::class);
        $this->app->singleton(ProxyService::class);
    }

    public function boot(): void
    {
        //
    }
}
