<?php

declare(strict_types=1);

use App\Infrastructure\Asset\Asset\Models\AssetModel;
use App\Presentation\Http\Controllers\Asset\AssetPdfController;
use Illuminate\Support\Facades\Route;

Route::get('assets/export/list-pdf', [AssetPdfController::class, 'index'])
    ->can('export', AssetModel::class)
    ->name('assets.export.pdf');

Route::get('assets/{record}/pdf', [AssetPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('assets.pdf');
