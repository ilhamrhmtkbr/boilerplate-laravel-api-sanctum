<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Payment\Models\PaymentModel;
use App\Presentation\Http\Controllers\Finance\PaymentController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('payments')->name('payments.')->group(function (): void {
    Route::get('/', [PaymentController::class, 'index'])
        ->can('viewAny', PaymentModel::class)->name('index');
    Route::post('/', [PaymentController::class, 'store'])
        ->can('create', PaymentModel::class)->name('store');
    Route::get('{record}', [PaymentController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PaymentController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PaymentController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
