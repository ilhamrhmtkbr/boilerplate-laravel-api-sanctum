<?php

declare(strict_types=1);

use App\Infrastructure\Sales\Customer\Models\CustomerModel;
use App\Presentation\Http\Controllers\Sales\CustomerController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/sales (wajib login).
Route::prefix('customers')->name('customers.')->group(function (): void {
    Route::get('/', [CustomerController::class, 'index'])
        ->can('viewAny', CustomerModel::class)->name('index');
    Route::post('/', [CustomerController::class, 'store'])
        ->can('create', CustomerModel::class)->name('store');
    Route::get('{record}', [CustomerController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [CustomerController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [CustomerController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
