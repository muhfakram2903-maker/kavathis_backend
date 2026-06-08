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
        $this->app->bind(
            \App\Repositories\Interfaces\HotelRepositoryInterface::class,
            \App\Repositories\Implementations\HotelRepository::class
        );

        $this->app->bind(
            \App\Repositories\Interfaces\RoomRepositoryInterface::class,
            \App\Repositories\Implementations\RoomRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
