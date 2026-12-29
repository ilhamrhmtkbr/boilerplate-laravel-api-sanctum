<?php

declare(strict_types=1);

use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;
use App\Presentation\Http\Controllers\Finance\BankAccountController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('bank-accounts')->name('bank-accounts.')->group(function (): void {
    Route::get('/', [BankAccountController::class, 'index'])
        ->can('viewAny', BankAccountModel::class)->name('index');
    Route::post('/', [BankAccountController::class, 'store'])
        ->can('create', BankAccountModel::class)->name('store');
    Route::get('{record}', [BankAccountController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [BankAccountController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [BankAccountController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
