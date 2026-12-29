<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;
use App\Presentation\Http\Controllers\Sales\SalesReturnController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/sales (wajib login).
Route::prefix('sales-returns')->name('sales-returns.')->group(function (): void {
    Route::get('/', [SalesReturnController::class, 'index'])
        ->can('viewAny', SalesReturnModel::class)->name('index');
    Route::post('/', [SalesReturnController::class, 'store'])
        ->can('create', SalesReturnModel::class)->name('store');
    Route::get('{record}', [SalesReturnController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [SalesReturnController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [SalesReturnController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
