<?php

declare(strict_types=1);

use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;
use App\Presentation\Http\Controllers\Finance\FiscalYearController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('fiscal-years')->name('fiscal-years.')->group(function (): void {
    Route::get('/', [FiscalYearController::class, 'index'])
        ->can('viewAny', FiscalYearModel::class)->name('index');
    Route::post('/', [FiscalYearController::class, 'store'])
        ->can('create', FiscalYearModel::class)->name('store');
    Route::get('{record}', [FiscalYearController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [FiscalYearController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [FiscalYearController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
