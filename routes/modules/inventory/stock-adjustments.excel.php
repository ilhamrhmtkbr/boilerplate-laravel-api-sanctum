<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;
use App\Presentation\Http\Controllers\Inventory\StockAdjustmentExportController;
use Illuminate\Support\Facades\Route;

Route::get('stock-adjustments/export/excel', StockAdjustmentExportController::class)
    ->can('export', StockAdjustmentModel::class)
    ->name('stock-adjustments.export.excel');
