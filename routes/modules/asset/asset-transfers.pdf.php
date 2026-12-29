<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;
use App\Presentation\Http\Controllers\Asset\AssetTransferPdfController;
use Illuminate\Support\Facades\Route;

Route::get('asset-transfers/export/list-pdf', [AssetTransferPdfController::class, 'index'])
    ->can('export', AssetTransferModel::class)
    ->name('asset-transfers.export.pdf');

Route::get('asset-transfers/{record}/pdf', [AssetTransferPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('asset-transfers.pdf');
