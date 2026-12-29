<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;
use App\Presentation\Http\Controllers\Inventory\ProductCategoryPdfController;
use Illuminate\Support\Facades\Route;

Route::get('product-categories/export/list-pdf', [ProductCategoryPdfController::class, 'index'])
    ->can('export', ProductCategoryModel::class)
    ->name('product-categories.export.pdf');

Route::get('product-categories/{record}/pdf', [ProductCategoryPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('product-categories.pdf');
