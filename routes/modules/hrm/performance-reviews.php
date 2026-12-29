<?php

declare(strict_types=1);

use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;
use App\Presentation\Http\Controllers\HRM\PerformanceReviewController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('performance-reviews')->name('performance-reviews.')->group(function (): void {
    Route::get('/', [PerformanceReviewController::class, 'index'])
        ->can('viewAny', PerformanceReviewModel::class)->name('index');
    Route::post('/', [PerformanceReviewController::class, 'store'])
        ->can('create', PerformanceReviewModel::class)->name('store');
    Route::get('{record}', [PerformanceReviewController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PerformanceReviewController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PerformanceReviewController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
