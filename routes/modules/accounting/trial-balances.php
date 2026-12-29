<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;
use App\Presentation\Http\Controllers\Accounting\TrialBalanceController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/accounting (wajib login).
Route::prefix('trial-balances')->name('trial-balances.')->group(function (): void {
    Route::get('/', [TrialBalanceController::class, 'index'])
        ->can('viewAny', TrialBalanceModel::class)->name('index');
    Route::post('/', [TrialBalanceController::class, 'store'])
        ->can('create', TrialBalanceModel::class)->name('store');
    Route::get('{record}', [TrialBalanceController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [TrialBalanceController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [TrialBalanceController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
