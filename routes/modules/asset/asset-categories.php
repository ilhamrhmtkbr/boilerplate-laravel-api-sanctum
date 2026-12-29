<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;
use App\Presentation\Http\Controllers\Asset\AssetCategoryController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/asset (wajib login).
Route::prefix('asset-categories')->name('asset-categories.')->group(function (): void {
    Route::get('/', [AssetCategoryController::class, 'index'])
        ->can('viewAny', AssetCategoryModel::class)->name('index');
    Route::post('/', [AssetCategoryController::class, 'store'])
        ->can('create', AssetCategoryModel::class)->name('store');
    Route::get('{record}', [AssetCategoryController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AssetCategoryController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AssetCategoryController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
