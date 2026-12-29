<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\Vendor\Models\VendorModel;
use App\Presentation\Http\Controllers\Procurement\VendorController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/procurement (wajib login).
Route::prefix('vendors')->name('vendors.')->group(function (): void {
    Route::get('/', [VendorController::class, 'index'])
        ->can('viewAny', VendorModel::class)->name('index');
    Route::post('/', [VendorController::class, 'store'])
        ->can('create', VendorModel::class)->name('store');
    Route::get('{record}', [VendorController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [VendorController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [VendorController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
