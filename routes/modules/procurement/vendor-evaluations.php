<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;
use App\Presentation\Http\Controllers\Procurement\VendorEvaluationController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/procurement (wajib login).
Route::prefix('vendor-evaluations')->name('vendor-evaluations.')->group(function (): void {
    Route::get('/', [VendorEvaluationController::class, 'index'])
        ->can('viewAny', VendorEvaluationModel::class)->name('index');
    Route::post('/', [VendorEvaluationController::class, 'store'])
        ->can('create', VendorEvaluationModel::class)->name('store');
    Route::get('{record}', [VendorEvaluationController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [VendorEvaluationController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [VendorEvaluationController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
