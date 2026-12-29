<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;
use App\Presentation\Http\Controllers\Finance\InvoiceExportController;
use Illuminate\Support\Facades\Route;

Route::get('invoices/export/excel', InvoiceExportController::class)
    ->can('export', InvoiceModel::class)
    ->name('invoices.export.excel');
