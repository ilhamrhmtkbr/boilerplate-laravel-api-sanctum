<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Budget\Models\BudgetModel;
use App\Presentation\Http\Controllers\Finance\BudgetController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('budgets')->name('budgets.')->group(function (): void {
    Route::get('/', [BudgetController::class, 'index'])
        ->can('viewAny', BudgetModel::class)->name('index');
    Route::post('/', [BudgetController::class, 'store'])
        ->can('create', BudgetModel::class)->name('store');
    Route::get('{record}', [BudgetController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [BudgetController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [BudgetController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
