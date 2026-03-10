<?php

namespace App\Providers;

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
        // Share global variables to all views
        view()->share([
            'app_name' => config('app.name', 'Fashion Shop'),
            'app_url' => config('app.url', 'http://localhost:8000'),
        ]);
    }
}
