<?php

declare(strict_types=1);

use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;
use App\Presentation\Http\Controllers\Finance\TaxRateExportController;
use Illuminate\Support\Facades\Route;

Route::get('tax-rates/export/excel', TaxRateExportController::class)
    ->can('export', TaxRateModel::class)
    ->name('tax-rates.export.excel');
