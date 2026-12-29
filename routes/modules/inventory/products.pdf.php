<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\Product\Models\ProductModel;
use App\Presentation\Http\Controllers\Inventory\ProductPdfController;
use Illuminate\Support\Facades\Route;

Route::get('products/export/list-pdf', [ProductPdfController::class, 'index'])
    ->can('export', ProductModel::class)
    ->name('products.export.pdf');

Route::get('products/{record}/pdf', [ProductPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('products.pdf');
