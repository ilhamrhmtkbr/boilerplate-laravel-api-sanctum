<?php

declare(strict_types=1);

use App\Infrastructure\Sales\PriceList\Models\PriceListModel;
use App\Presentation\Http\Controllers\Sales\PriceListExportController;
use Illuminate\Support\Facades\Route;

Route::get('price-lists/export/excel', PriceListExportController::class)
    ->can('export', PriceListModel::class)
    ->name('price-lists.export.excel');
