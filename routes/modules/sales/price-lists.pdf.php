<?php

declare(strict_types=1);

use App\Infrastructure\Sales\PriceList\Models\PriceListModel;
use App\Presentation\Http\Controllers\Sales\PriceListPdfController;
use Illuminate\Support\Facades\Route;

Route::get('price-lists/export/list-pdf', [PriceListPdfController::class, 'index'])
    ->can('export', PriceListModel::class)
    ->name('price-lists.export.pdf');

Route::get('price-lists/{record}/pdf', [PriceListPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('price-lists.pdf');
