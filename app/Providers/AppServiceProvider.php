<?php

namespace App\Providers;

use Detection\MobileDetect;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('mobile-detect', function () {
            return new MobileDetect();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        Schema::defaultStringLength(191);

        Blade::if('desktop', function () {
            return ! app('mobile-detect')->isMobile();
        });

        Blade::if('handheld', function () {
            return app('mobile-detect')->isMobile();
        });
    }
}
