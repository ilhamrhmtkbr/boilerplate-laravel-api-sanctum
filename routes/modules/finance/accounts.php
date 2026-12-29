<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Account\Models\AccountModel;
use App\Presentation\Http\Controllers\Finance\AccountController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('accounts')->name('accounts.')->group(function (): void {
    Route::get('/', [AccountController::class, 'index'])
        ->can('viewAny', AccountModel::class)->name('index');
    Route::post('/', [AccountController::class, 'store'])
        ->can('create', AccountModel::class)->name('store');
    Route::get('{record}', [AccountController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AccountController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AccountController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
