<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;
use App\Presentation\Http\Controllers\Inventory\StockAdjustmentController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/inventory (wajib login).
Route::prefix('stock-adjustments')->name('stock-adjustments.')->group(function (): void {
    Route::get('/', [StockAdjustmentController::class, 'index'])
        ->can('viewAny', StockAdjustmentModel::class)->name('index');
    Route::post('/', [StockAdjustmentController::class, 'store'])
        ->can('create', StockAdjustmentModel::class)->name('store');
    Route::get('{record}', [StockAdjustmentController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [StockAdjustmentController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [StockAdjustmentController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
