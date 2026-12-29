<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;
use App\Presentation\Http\Controllers\Sales\SalesOrderItemExportController;
use Illuminate\Support\Facades\Route;

Route::get('sales-order-items/export/excel', SalesOrderItemExportController::class)
    ->can('export', SalesOrderItemModel::class)
    ->name('sales-order-items.export.excel');
