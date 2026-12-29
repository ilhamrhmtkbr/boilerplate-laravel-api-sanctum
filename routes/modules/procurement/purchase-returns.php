<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseReturnController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/procurement (wajib login).
Route::prefix('purchase-returns')->name('purchase-returns.')->group(function (): void {
    Route::get('/', [PurchaseReturnController::class, 'index'])
        ->can('viewAny', PurchaseReturnModel::class)->name('index');
    Route::post('/', [PurchaseReturnController::class, 'store'])
        ->can('create', PurchaseReturnModel::class)->name('store');
    Route::get('{record}', [PurchaseReturnController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PurchaseReturnController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PurchaseReturnController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
