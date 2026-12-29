<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;
use App\Presentation\Http\Controllers\Inventory\StockOpnamePdfController;
use Illuminate\Support\Facades\Route;

Route::get('stock-opnames/export/list-pdf', [StockOpnamePdfController::class, 'index'])
    ->can('export', StockOpnameModel::class)
    ->name('stock-opnames.export.pdf');

Route::get('stock-opnames/{record}/pdf', [StockOpnamePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('stock-opnames.pdf');
