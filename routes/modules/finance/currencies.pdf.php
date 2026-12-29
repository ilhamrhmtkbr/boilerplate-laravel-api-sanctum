<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Currency\Models\CurrencyModel;
use App\Presentation\Http\Controllers\Finance\CurrencyPdfController;
use Illuminate\Support\Facades\Route;

Route::get('currencies/export/list-pdf', [CurrencyPdfController::class, 'index'])
    ->can('export', CurrencyModel::class)
    ->name('currencies.export.pdf');

Route::get('currencies/{record}/pdf', [CurrencyPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('currencies.pdf');
