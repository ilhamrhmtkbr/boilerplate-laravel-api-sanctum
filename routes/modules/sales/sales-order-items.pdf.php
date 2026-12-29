<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;
use App\Presentation\Http\Controllers\Sales\SalesOrderItemPdfController;
use Illuminate\Support\Facades\Route;

Route::get('sales-order-items/export/list-pdf', [SalesOrderItemPdfController::class, 'index'])
    ->can('export', SalesOrderItemModel::class)
    ->name('sales-order-items.export.pdf');

Route::get('sales-order-items/{record}/pdf', [SalesOrderItemPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('sales-order-items.pdf');
