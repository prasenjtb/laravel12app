<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SimpleLoggerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //Registerd in Service Container
        $this->app->singleton(Simplelogger::class, function($app){
            return new SimpleLogger();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //will Load if Registered
        \Log::debug('SimpleLoggerServiceProvider booted');
    }
}
