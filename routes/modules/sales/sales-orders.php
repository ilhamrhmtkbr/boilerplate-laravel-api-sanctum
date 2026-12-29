<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;
use App\Presentation\Http\Controllers\Sales\SalesOrderController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/sales (wajib login).
Route::prefix('sales-orders')->name('sales-orders.')->group(function (): void {
    Route::get('/', [SalesOrderController::class, 'index'])
        ->can('viewAny', SalesOrderModel::class)->name('index');
    Route::post('/', [SalesOrderController::class, 'store'])
        ->can('create', SalesOrderModel::class)->name('store');
    Route::get('{record}', [SalesOrderController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [SalesOrderController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [SalesOrderController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
