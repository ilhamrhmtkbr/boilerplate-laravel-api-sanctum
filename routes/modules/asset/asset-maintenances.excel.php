<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;
use App\Presentation\Http\Controllers\Asset\AssetMaintenanceExportController;
use Illuminate\Support\Facades\Route;

Route::get('asset-maintenances/export/excel', AssetMaintenanceExportController::class)
    ->can('export', AssetMaintenanceModel::class)
    ->name('asset-maintenances.export.excel');
