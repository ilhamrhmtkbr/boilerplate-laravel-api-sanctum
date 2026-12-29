<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;
use App\Presentation\Http\Controllers\Asset\AssetDisposalController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/asset (wajib login).
Route::prefix('asset-disposals')->name('asset-disposals.')->group(function (): void {
    Route::get('/', [AssetDisposalController::class, 'index'])
        ->can('viewAny', AssetDisposalModel::class)->name('index');
    Route::post('/', [AssetDisposalController::class, 'store'])
        ->can('create', AssetDisposalModel::class)->name('store');
    Route::get('{record}', [AssetDisposalController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AssetDisposalController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AssetDisposalController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
