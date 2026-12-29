<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;
use App\Presentation\Http\Controllers\Asset\AssetDepreciationPdfController;
use Illuminate\Support\Facades\Route;

Route::get('asset-depreciations/export/list-pdf', [AssetDepreciationPdfController::class, 'index'])
    ->can('export', AssetDepreciationModel::class)
    ->name('asset-depreciations.export.pdf');

Route::get('asset-depreciations/{record}/pdf', [AssetDepreciationPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('asset-depreciations.pdf');
