<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseOrderItemController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/procurement (wajib login).
Route::prefix('purchase-order-items')->name('purchase-order-items.')->group(function (): void {
    Route::get('/', [PurchaseOrderItemController::class, 'index'])
        ->can('viewAny', PurchaseOrderItemModel::class)->name('index');
    Route::post('/', [PurchaseOrderItemController::class, 'store'])
        ->can('create', PurchaseOrderItemModel::class)->name('store');
    Route::get('{record}', [PurchaseOrderItemController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PurchaseOrderItemController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PurchaseOrderItemController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
