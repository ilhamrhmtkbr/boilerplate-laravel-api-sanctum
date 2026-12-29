<?php

declare(strict_types=1);

use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;
use App\Presentation\Http\Controllers\Sales\SalesReturnExportController;
use Illuminate\Support\Facades\Route;

Route::get('sales-returns/export/excel', SalesReturnExportController::class)
    ->can('export', SalesReturnModel::class)
    ->name('sales-returns.export.excel');
