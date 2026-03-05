<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        //this method will prevent double encoding of html entities in blade templates
        Blade::withoutDoubleEncoding();
        Blade::anonymousComponentPath(resource_path('views/dashboard'), 'dashboard');
    }
}
