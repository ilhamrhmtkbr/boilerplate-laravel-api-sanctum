<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;
use App\Presentation\Http\Controllers\Asset\AssetTransferController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/asset (wajib login).
Route::prefix('asset-transfers')->name('asset-transfers.')->group(function (): void {
    Route::get('/', [AssetTransferController::class, 'index'])
        ->can('viewAny', AssetTransferModel::class)->name('index');
    Route::post('/', [AssetTransferController::class, 'store'])
        ->can('create', AssetTransferModel::class)->name('store');
    Route::get('{record}', [AssetTransferController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AssetTransferController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AssetTransferController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
