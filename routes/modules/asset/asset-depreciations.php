<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;
use App\Presentation\Http\Controllers\Asset\AssetDepreciationController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/asset (wajib login).
Route::prefix('asset-depreciations')->name('asset-depreciations.')->group(function (): void {
    Route::get('/', [AssetDepreciationController::class, 'index'])
        ->can('viewAny', AssetDepreciationModel::class)->name('index');
    Route::post('/', [AssetDepreciationController::class, 'store'])
        ->can('create', AssetDepreciationModel::class)->name('store');
    Route::get('{record}', [AssetDepreciationController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AssetDepreciationController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AssetDepreciationController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
