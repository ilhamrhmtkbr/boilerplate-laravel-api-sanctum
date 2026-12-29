<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;
use App\Presentation\Http\Controllers\Asset\AssetCategoryPdfController;
use Illuminate\Support\Facades\Route;

Route::get('asset-categories/export/list-pdf', [AssetCategoryPdfController::class, 'index'])
    ->can('export', AssetCategoryModel::class)
    ->name('asset-categories.export.pdf');

Route::get('asset-categories/{record}/pdf', [AssetCategoryPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('asset-categories.pdf');
