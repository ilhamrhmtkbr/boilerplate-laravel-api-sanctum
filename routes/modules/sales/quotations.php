<?php

declare(strict_types=1);

use App\Infrastructure\Sales\Quotation\Models\QuotationModel;
use App\Presentation\Http\Controllers\Sales\QuotationController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/sales (wajib login).
Route::prefix('quotations')->name('quotations.')->group(function (): void {
    Route::get('/', [QuotationController::class, 'index'])
        ->can('viewAny', QuotationModel::class)->name('index');
    Route::post('/', [QuotationController::class, 'store'])
        ->can('create', QuotationModel::class)->name('store');
    Route::get('{record}', [QuotationController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [QuotationController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [QuotationController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
