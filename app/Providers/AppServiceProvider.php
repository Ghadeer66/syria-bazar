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
        $this->loadMigrationsFrom(base_path('Modules/Products/Database/Migrations'));
        $this->loadMigrationsFrom(base_path('Modules/Categories/Database/Migrations'));

        // Load Module Routes
        \Illuminate\Support\Facades\Route::middleware('api')
            ->prefix('api')
            ->group(base_path('Modules/Products/Routes/api.php'));

        \Illuminate\Support\Facades\Route::middleware('api')
            ->prefix('api')
            ->group(base_path('Modules/Categories/Routes/api.php'));
    }
}
