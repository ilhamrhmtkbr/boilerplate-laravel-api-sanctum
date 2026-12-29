<?php

declare(strict_types=1);

use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;
use App\Presentation\Http\Controllers\Finance\CostCenterController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('cost-centers')->name('cost-centers.')->group(function (): void {
    Route::get('/', [CostCenterController::class, 'index'])
        ->can('viewAny', CostCenterModel::class)->name('index');
    Route::post('/', [CostCenterController::class, 'store'])
        ->can('create', CostCenterModel::class)->name('store');
    Route::get('{record}', [CostCenterController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [CostCenterController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [CostCenterController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
