<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Currency\Models\CurrencyModel;
use App\Presentation\Http\Controllers\Finance\CurrencyController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('currencies')->name('currencies.')->group(function (): void {
    Route::get('/', [CurrencyController::class, 'index'])
        ->can('viewAny', CurrencyModel::class)->name('index');
    Route::post('/', [CurrencyController::class, 'store'])
        ->can('create', CurrencyModel::class)->name('store');
    Route::get('{record}', [CurrencyController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [CurrencyController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [CurrencyController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
