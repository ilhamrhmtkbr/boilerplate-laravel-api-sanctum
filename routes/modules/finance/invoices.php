<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;
use App\Presentation\Http\Controllers\Finance\InvoiceController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('invoices')->name('invoices.')->group(function (): void {
    Route::get('/', [InvoiceController::class, 'index'])
        ->can('viewAny', InvoiceModel::class)->name('index');
    Route::post('/', [InvoiceController::class, 'store'])
        ->can('create', InvoiceModel::class)->name('store');
    Route::get('{record}', [InvoiceController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [InvoiceController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [InvoiceController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
