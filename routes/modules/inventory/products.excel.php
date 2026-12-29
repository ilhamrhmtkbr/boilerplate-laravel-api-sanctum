<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\Product\Models\ProductModel;
use App\Presentation\Http\Controllers\Inventory\ProductExportController;
use Illuminate\Support\Facades\Route;

Route::get('products/export/excel', ProductExportController::class)
    ->can('export', ProductModel::class)
    ->name('products.export.excel');
