<?php

declare(strict_types=1);

use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;
use App\Presentation\Http\Controllers\Finance\TaxRatePdfController;
use Illuminate\Support\Facades\Route;

Route::get('tax-rates/export/list-pdf', [TaxRatePdfController::class, 'index'])
    ->can('export', TaxRateModel::class)
    ->name('tax-rates.export.pdf');

Route::get('tax-rates/{record}/pdf', [TaxRatePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('tax-rates.pdf');
