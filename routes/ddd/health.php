<?php

declare(strict_types=1);

use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Support\Facades\Route;

// Publik (tanpa login), untuk load balancer / monitoring.
Route::get('health', fn () => ApiResponse::success([
    'app' => config('app.name'),
    'timestamp' => now()->toIso8601String(),
]))->name('health');
