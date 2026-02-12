<?php 

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        parent::boot();

        // Menambahkan middleware untuk route tertentu
        Route::middleware(['web', 'check.auth'])->group(function () {
            Route::get('/dashboard', function () {
                return view('dashboard');
            });
        });
    }
}
