<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        $this->routes(function () {
            Route::prefix('api') // Postavlja prefiks "api"
                ->middleware('api') // Middleware za API rute
                ->group(base_path('routes/api.php')); // Učitaj API rute

            Route::middleware('web') // Middleware za web rute
                ->group(base_path('routes/web.php')); // Učitaj Web rute
        });
    }
}
