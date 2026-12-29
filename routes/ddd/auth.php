<?php

declare(strict_types=1);

use App\Presentation\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di dalam prefix API (default "api/v1").
Route::prefix('auth')->name('auth.')->group(function (): void {
    Route::middleware('throttle:ddd-login')->group(function (): void {
        Route::post('login', [AuthController::class, 'login'])->name('login');
        Route::post('login/google', [AuthController::class, 'google'])->name('login.google');
    });

    Route::middleware('ddd.auth')->group(function (): void {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('me', [AuthController::class, 'me'])->name('me');
    });
});
