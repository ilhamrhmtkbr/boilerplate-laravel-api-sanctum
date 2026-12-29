<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;
use App\Presentation\Http\Controllers\Inventory\StockAdjustmentPdfController;
use Illuminate\Support\Facades\Route;

Route::get('stock-adjustments/export/list-pdf', [StockAdjustmentPdfController::class, 'index'])
    ->can('export', StockAdjustmentModel::class)
    ->name('stock-adjustments.export.pdf');

Route::get('stock-adjustments/{record}/pdf', [StockAdjustmentPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('stock-adjustments.pdf');
