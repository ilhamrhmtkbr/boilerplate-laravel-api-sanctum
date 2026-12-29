<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;
use App\Presentation\Http\Controllers\Sales\SalesOrderItemController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/sales (wajib login).
Route::prefix('sales-order-items')->name('sales-order-items.')->group(function (): void {
    Route::get('/', [SalesOrderItemController::class, 'index'])
        ->can('viewAny', SalesOrderItemModel::class)->name('index');
    Route::post('/', [SalesOrderItemController::class, 'store'])
        ->can('create', SalesOrderItemModel::class)->name('store');
    Route::get('{record}', [SalesOrderItemController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [SalesOrderItemController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [SalesOrderItemController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
