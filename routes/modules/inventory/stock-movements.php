<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;
use App\Presentation\Http\Controllers\Inventory\StockMovementController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/inventory (wajib login).
Route::prefix('stock-movements')->name('stock-movements.')->group(function (): void {
    Route::get('/', [StockMovementController::class, 'index'])
        ->can('viewAny', StockMovementModel::class)->name('index');
    Route::post('/', [StockMovementController::class, 'store'])
        ->can('create', StockMovementModel::class)->name('store');
    Route::get('{record}', [StockMovementController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [StockMovementController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [StockMovementController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
