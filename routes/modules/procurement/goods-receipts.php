<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;
use App\Presentation\Http\Controllers\Procurement\GoodsReceiptController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/procurement (wajib login).
Route::prefix('goods-receipts')->name('goods-receipts.')->group(function (): void {
    Route::get('/', [GoodsReceiptController::class, 'index'])
        ->can('viewAny', GoodsReceiptModel::class)->name('index');
    Route::post('/', [GoodsReceiptController::class, 'store'])
        ->can('create', GoodsReceiptModel::class)->name('store');
    Route::get('{record}', [GoodsReceiptController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [GoodsReceiptController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [GoodsReceiptController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
