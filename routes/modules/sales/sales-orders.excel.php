<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;
use App\Presentation\Http\Controllers\Sales\SalesOrderExportController;
use Illuminate\Support\Facades\Route;

Route::get('sales-orders/export/excel', SalesOrderExportController::class)
    ->can('export', SalesOrderModel::class)
    ->name('sales-orders.export.excel');
