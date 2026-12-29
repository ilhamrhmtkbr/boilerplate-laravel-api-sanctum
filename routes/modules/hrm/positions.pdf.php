<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Position\Models\PositionModel;
use App\Presentation\Http\Controllers\HRM\PositionPdfController;
use Illuminate\Support\Facades\Route;

Route::get('positions/export/list-pdf', [PositionPdfController::class, 'index'])
    ->can('export', PositionModel::class)
    ->name('positions.export.pdf');

Route::get('positions/{record}/pdf', [PositionPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('positions.pdf');
