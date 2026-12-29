<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;
use App\Presentation\Http\Controllers\Inventory\StockOpnameExportController;
use Illuminate\Support\Facades\Route;

Route::get('stock-opnames/export/excel', StockOpnameExportController::class)
    ->can('export', StockOpnameModel::class)
    ->name('stock-opnames.export.excel');
