<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseRequestController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/procurement (wajib login).
Route::prefix('purchase-requests')->name('purchase-requests.')->group(function (): void {
    Route::get('/', [PurchaseRequestController::class, 'index'])
        ->can('viewAny', PurchaseRequestModel::class)->name('index');
    Route::post('/', [PurchaseRequestController::class, 'store'])
        ->can('create', PurchaseRequestModel::class)->name('store');
    Route::get('{record}', [PurchaseRequestController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PurchaseRequestController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PurchaseRequestController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
