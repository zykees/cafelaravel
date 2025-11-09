<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\LineMessagingService;

class LineServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(LineMessagingService::class, function ($app) {
            return new LineMessagingService();
        });
    }

    public function boot()
    {
        //
    }
}
