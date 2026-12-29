<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;
use App\Presentation\Http\Controllers\Sales\SalesReturnPdfController;
use Illuminate\Support\Facades\Route;

Route::get('sales-returns/export/list-pdf', [SalesReturnPdfController::class, 'index'])
    ->can('export', SalesReturnModel::class)
    ->name('sales-returns.export.pdf');

Route::get('sales-returns/{record}/pdf', [SalesReturnPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('sales-returns.pdf');
