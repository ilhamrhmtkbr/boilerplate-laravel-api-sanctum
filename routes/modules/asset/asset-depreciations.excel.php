<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;
use App\Presentation\Http\Controllers\Asset\AssetDepreciationExportController;
use Illuminate\Support\Facades\Route;

Route::get('asset-depreciations/export/excel', AssetDepreciationExportController::class)
    ->can('export', AssetDepreciationModel::class)
    ->name('asset-depreciations.export.excel');
