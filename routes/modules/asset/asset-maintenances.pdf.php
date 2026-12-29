<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;
use App\Presentation\Http\Controllers\Asset\AssetMaintenancePdfController;
use Illuminate\Support\Facades\Route;

Route::get('asset-maintenances/export/list-pdf', [AssetMaintenancePdfController::class, 'index'])
    ->can('export', AssetMaintenanceModel::class)
    ->name('asset-maintenances.export.pdf');

Route::get('asset-maintenances/{record}/pdf', [AssetMaintenancePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('asset-maintenances.pdf');
