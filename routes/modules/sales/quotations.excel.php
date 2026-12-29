<?php

declare(strict_types=1);

use App\Infrastructure\Sales\Quotation\Models\QuotationModel;
use App\Presentation\Http\Controllers\Sales\QuotationExportController;
use Illuminate\Support\Facades\Route;

Route::get('quotations/export/excel', QuotationExportController::class)
    ->can('export', QuotationModel::class)
    ->name('quotations.export.excel');
