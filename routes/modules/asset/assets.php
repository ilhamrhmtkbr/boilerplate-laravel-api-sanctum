<?php

declare(strict_types=1);

use App\Infrastructure\Asset\Asset\Models\AssetModel;
use App\Presentation\Http\Controllers\Asset\AssetController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/asset (wajib login).
Route::prefix('assets')->name('assets.')->group(function (): void {
    Route::get('/', [AssetController::class, 'index'])
        ->can('viewAny', AssetModel::class)->name('index');
    Route::post('/', [AssetController::class, 'store'])
        ->can('create', AssetModel::class)->name('store');
    Route::get('{record}', [AssetController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AssetController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AssetController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
