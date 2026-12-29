<?php

declare(strict_types=1);

use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;
use App\Presentation\Http\Controllers\Sales\DeliveryOrderController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/sales (wajib login).
Route::prefix('delivery-orders')->name('delivery-orders.')->group(function (): void {
    Route::get('/', [DeliveryOrderController::class, 'index'])
        ->can('viewAny', DeliveryOrderModel::class)->name('index');
    Route::post('/', [DeliveryOrderController::class, 'store'])
        ->can('create', DeliveryOrderModel::class)->name('store');
    Route::get('{record}', [DeliveryOrderController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [DeliveryOrderController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [DeliveryOrderController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
