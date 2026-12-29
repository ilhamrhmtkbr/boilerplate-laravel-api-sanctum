<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;
use App\Presentation\Http\Controllers\Sales\SalesOrderPdfController;
use Illuminate\Support\Facades\Route;

Route::get('sales-orders/export/list-pdf', [SalesOrderPdfController::class, 'index'])
    ->can('export', SalesOrderModel::class)
    ->name('sales-orders.export.pdf');

Route::get('sales-orders/{record}/pdf', [SalesOrderPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('sales-orders.pdf');
