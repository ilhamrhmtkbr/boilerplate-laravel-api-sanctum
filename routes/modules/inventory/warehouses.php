<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;
use App\Presentation\Http\Controllers\Inventory\WarehouseController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/inventory (wajib login).
Route::prefix('warehouses')->name('warehouses.')->group(function (): void {
    Route::get('/', [WarehouseController::class, 'index'])
        ->can('viewAny', WarehouseModel::class)->name('index');
    Route::post('/', [WarehouseController::class, 'store'])
        ->can('create', WarehouseModel::class)->name('store');
    Route::get('{record}', [WarehouseController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [WarehouseController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [WarehouseController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
