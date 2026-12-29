<?php

declare(strict_types=1);

use App\Infrastructure\Asset\Asset\Models\AssetModel;
use App\Presentation\Http\Controllers\Asset\AssetExportController;
use Illuminate\Support\Facades\Route;

Route::get('assets/export/excel', AssetExportController::class)
    ->can('export', AssetModel::class)
    ->name('assets.export.excel');
