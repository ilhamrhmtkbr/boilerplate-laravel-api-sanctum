<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;
use App\Presentation\Http\Controllers\Inventory\ProductCategoryExportController;
use Illuminate\Support\Facades\Route;

Route::get('product-categories/export/excel', ProductCategoryExportController::class)
    ->can('export', ProductCategoryModel::class)
    ->name('product-categories.export.excel');
