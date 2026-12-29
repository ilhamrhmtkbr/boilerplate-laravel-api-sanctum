<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;
use App\Presentation\Http\Controllers\Asset\AssetMaintenanceController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/asset (wajib login).
Route::prefix('asset-maintenances')->name('asset-maintenances.')->group(function (): void {
    Route::get('/', [AssetMaintenanceController::class, 'index'])
        ->can('viewAny', AssetMaintenanceModel::class)->name('index');
    Route::post('/', [AssetMaintenanceController::class, 'store'])
        ->can('create', AssetMaintenanceModel::class)->name('store');
    Route::get('{record}', [AssetMaintenanceController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AssetMaintenanceController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AssetMaintenanceController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
