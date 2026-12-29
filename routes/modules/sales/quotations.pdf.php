<?php

declare(strict_types=1);

use App\Infrastructure\Sales\Quotation\Models\QuotationModel;
use App\Presentation\Http\Controllers\Sales\QuotationPdfController;
use Illuminate\Support\Facades\Route;

Route::get('quotations/export/list-pdf', [QuotationPdfController::class, 'index'])
    ->can('export', QuotationModel::class)
    ->name('quotations.export.pdf');

Route::get('quotations/{record}/pdf', [QuotationPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('quotations.pdf');
