<?php

declare(strict_types=1);

use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;
use App\Presentation\Http\Controllers\Finance\FiscalYearExportController;
use Illuminate\Support\Facades\Route;

Route::get('fiscal-years/export/excel', FiscalYearExportController::class)
    ->can('export', FiscalYearModel::class)
    ->name('fiscal-years.export.excel');
