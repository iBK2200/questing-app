<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\EnemyService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        app()->singleton("enemyService", function ($app) {
            return new EnemyService("https://www.dnd5eapi.co/api/2014");
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
