<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;
use App\Presentation\Http\Controllers\Finance\InvoicePdfController;
use Illuminate\Support\Facades\Route;

Route::get('invoices/export/list-pdf', [InvoicePdfController::class, 'index'])
    ->can('export', InvoiceModel::class)
    ->name('invoices.export.pdf');

Route::get('invoices/{record}/pdf', [InvoicePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('invoices.pdf');
