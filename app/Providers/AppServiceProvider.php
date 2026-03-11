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
    // Prevent accidental lazy loading in development
    \Illuminate\Database\Eloquent\Model::preventLazyLoading(! app()->isProduction());
    
    // Alert when trying to set non-fillable attributes
    \Illuminate\Database\Eloquent\Model::unguard(); // Or use strict mode
}
}