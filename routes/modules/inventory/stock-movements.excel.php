<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;
use App\Presentation\Http\Controllers\Inventory\StockMovementExportController;
use Illuminate\Support\Facades\Route;

Route::get('stock-movements/export/excel', StockMovementExportController::class)
    ->can('export', StockMovementModel::class)
    ->name('stock-movements.export.excel');
