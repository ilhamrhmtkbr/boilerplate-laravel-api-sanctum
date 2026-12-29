<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Currency\Models\CurrencyModel;
use App\Presentation\Http\Controllers\Finance\CurrencyExportController;
use Illuminate\Support\Facades\Route;

Route::get('currencies/export/excel', CurrencyExportController::class)
    ->can('export', CurrencyModel::class)
    ->name('currencies.export.excel');
