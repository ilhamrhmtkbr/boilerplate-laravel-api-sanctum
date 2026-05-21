<?php

declare(strict_types=1);

use App\Helpers\ResponseApiHelper;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Auth strategy: Laravel Sanctum Personal Access Token (PAT)
| stored in httpOnly + Secure + SameSite=Strict cookie ('sanctum_token').
|
| The 'auth.sanctum' middleware alias must be registered:
|
|   Laravel 11 (bootstrap/app.php):
|     ->withMiddleware(function (Middleware $middleware) {
|         $middleware->alias([
|             'auth.sanctum' => \App\Presentation\Http\Middleware\CheckSanctumCookie::class,
|         ]);
|     })
|
|   Laravel 10 (app/Http/Kernel.php):
|     protected $routeMiddleware = [
|         'auth.sanctum' => \App\Presentation\Http\Middleware\CheckSanctumCookie::class,
|     ];
|
| Ensure Sanctum is installed and migrated:
|   composer require laravel/sanctum
|   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
|   php artisan migrate
|
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.v1.')->group(function () {

    // ── Public: Auth routes (login, google, refresh, logout, me) ──
    require __DIR__ . '/api/auth.php';

    // ── Protected: All ERP module routes ──────────────────────────
    Route::middleware(['auth.sanctum'])->group(function () {

        require __DIR__ . '/api/finance.php';
        require __DIR__ . '/api/hrm.php';
        require __DIR__ . '/api/inventory.php';
        require __DIR__ . '/api/sales.php';
        require __DIR__ . '/api/procurement.php';
        require __DIR__ . '/api/asset.php';
        require __DIR__ . '/api/crm.php';
        require __DIR__ . '/api/project.php';
        require __DIR__ . '/api/accounting.php';

    });

});

// Health check — always public
Route::get('/health', fn () => ResponseApiHelper::success('OK', [
    'timestamp' => now()->toIso8601String(),
    'app'       => config('app.name'),
]))->name('health');
