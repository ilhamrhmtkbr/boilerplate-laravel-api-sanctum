<?php

declare(strict_types=1);

use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;
use App\Presentation\Http\Controllers\Asset\AssetDisposalExportController;
use Illuminate\Support\Facades\Route;

Route::get('asset-disposals/export/excel', AssetDisposalExportController::class)
    ->can('export', AssetDisposalModel::class)
    ->name('asset-disposals.export.excel');
