<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;
use App\Presentation\Http\Controllers\Inventory\StockMovementPdfController;
use Illuminate\Support\Facades\Route;

Route::get('stock-movements/export/list-pdf', [StockMovementPdfController::class, 'index'])
    ->can('export', StockMovementModel::class)
    ->name('stock-movements.export.pdf');

Route::get('stock-movements/{record}/pdf', [StockMovementPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('stock-movements.pdf');
