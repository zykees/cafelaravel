<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Models\About;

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
        // Set custom pagination view
        Paginator::defaultView('custom.pagination');
        Paginator::defaultSimpleView('custom.simple-pagination');
        
        // Force HTTPS when running on ngrok or production
        if (config('app.env') !== 'local' || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }
        
        // Force HTTPS for ngrok
        if (str_contains(request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }
        
        // Share About data to all views so footer can display dynamic content
        try {
            $about = About::first();
        } catch (\Exception $e) {
            $about = null;
        }

        View::share('about', $about);
    }
}
