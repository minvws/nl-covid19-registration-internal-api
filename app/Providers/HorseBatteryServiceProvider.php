<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\HorseBatteryService;
use Illuminate\Support\ServiceProvider;

class HorseBatteryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(HorseBatteryService::class, function () {
            return new HorseBatteryService(resource_path('lang/' . config('app.locale') . '/wordlist.txt'));
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
    }
}
