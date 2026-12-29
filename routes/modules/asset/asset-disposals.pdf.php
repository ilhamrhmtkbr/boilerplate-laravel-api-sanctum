<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;
use App\Presentation\Http\Controllers\Asset\AssetDisposalPdfController;
use Illuminate\Support\Facades\Route;

Route::get('asset-disposals/export/list-pdf', [AssetDisposalPdfController::class, 'index'])
    ->can('export', AssetDisposalModel::class)
    ->name('asset-disposals.export.pdf');

Route::get('asset-disposals/{record}/pdf', [AssetDisposalPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('asset-disposals.pdf');
