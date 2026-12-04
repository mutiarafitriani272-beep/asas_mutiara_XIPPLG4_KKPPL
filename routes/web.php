<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;

Route::get('/', [AuthController::class, 'index'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::middleware('auth')->group(function () {

    Route::middleware(function ($request, $next) {
        abort_unless(auth()->user()->role === 'admin', 403);
        return $next($request);
    })->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/guru', [GuruController::class, 'index'])
            ->name('guru');

        Route::view('/about', 'about')
            ->name('about');

    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});