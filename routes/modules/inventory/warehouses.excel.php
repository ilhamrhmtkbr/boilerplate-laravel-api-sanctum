<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;
use App\Presentation\Http\Controllers\Inventory\WarehouseExportController;
use Illuminate\Support\Facades\Route;

Route::get('warehouses/export/excel', WarehouseExportController::class)
    ->can('export', WarehouseModel::class)
    ->name('warehouses.export.excel');
