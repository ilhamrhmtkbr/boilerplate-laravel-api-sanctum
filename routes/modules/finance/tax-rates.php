<?php

declare(strict_types=1);

use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;
use App\Presentation\Http\Controllers\Finance\TaxRateController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('tax-rates')->name('tax-rates.')->group(function (): void {
    Route::get('/', [TaxRateController::class, 'index'])
        ->can('viewAny', TaxRateModel::class)->name('index');
    Route::post('/', [TaxRateController::class, 'store'])
        ->can('create', TaxRateModel::class)->name('store');
    Route::get('{record}', [TaxRateController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [TaxRateController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [TaxRateController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
