<?php

declare(strict_types=1);

use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;
use App\Presentation\Http\Controllers\Finance\ExpenseClaimController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('expense-claims')->name('expense-claims.')->group(function (): void {
    Route::get('/', [ExpenseClaimController::class, 'index'])
        ->can('viewAny', ExpenseClaimModel::class)->name('index');
    Route::post('/', [ExpenseClaimController::class, 'store'])
        ->can('create', ExpenseClaimModel::class)->name('store');
    Route::get('{record}', [ExpenseClaimController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ExpenseClaimController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ExpenseClaimController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
