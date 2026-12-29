<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;
use App\Presentation\Http\Controllers\Inventory\WarehousePdfController;
use Illuminate\Support\Facades\Route;

Route::get('warehouses/export/list-pdf', [WarehousePdfController::class, 'index'])
    ->can('export', WarehouseModel::class)
    ->name('warehouses.export.pdf');

Route::get('warehouses/{record}/pdf', [WarehousePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('warehouses.pdf');
