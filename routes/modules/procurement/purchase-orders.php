<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseOrderController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/procurement (wajib login).
Route::prefix('purchase-orders')->name('purchase-orders.')->group(function (): void {
    Route::get('/', [PurchaseOrderController::class, 'index'])
        ->can('viewAny', PurchaseOrderModel::class)->name('index');
    Route::post('/', [PurchaseOrderController::class, 'store'])
        ->can('create', PurchaseOrderModel::class)->name('store');
    Route::get('{record}', [PurchaseOrderController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PurchaseOrderController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PurchaseOrderController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
