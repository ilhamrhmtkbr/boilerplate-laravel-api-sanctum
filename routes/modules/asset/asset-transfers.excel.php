<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;
use App\Presentation\Http\Controllers\Asset\AssetTransferExportController;
use Illuminate\Support\Facades\Route;

Route::get('asset-transfers/export/excel', AssetTransferExportController::class)
    ->can('export', AssetTransferModel::class)
    ->name('asset-transfers.export.excel');
