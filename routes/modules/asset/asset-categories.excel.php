<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;
use App\Presentation\Http\Controllers\Asset\AssetCategoryExportController;
use Illuminate\Support\Facades\Route;

Route::get('asset-categories/export/excel', AssetCategoryExportController::class)
    ->can('export', AssetCategoryModel::class)
    ->name('asset-categories.export.excel');
