<?php

namespace App\Providers;

use App\Support\VillageData;
use Illuminate\Support\Facades\View;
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
        // Footer, CTA, dan navigasi publik memakai data profil desa dari database.
        View::composer('layouts.public', function ($view) {
            $view->with('villageProfile', VillageData::profile());
        });
    }
}
