<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\ClientManagement\app\Repositories\ClientImplementation;
use Modules\ClientManagement\app\Repositories\ClientInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind Client Management Repository Interface to its Implementation
        $this->app->bind(ClientInterface::class, ClientImplementation::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}