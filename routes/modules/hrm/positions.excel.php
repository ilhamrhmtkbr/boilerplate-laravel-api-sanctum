<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Position\Models\PositionModel;
use App\Presentation\Http\Controllers\HRM\PositionExportController;
use Illuminate\Support\Facades\Route;

Route::get('positions/export/excel', PositionExportController::class)
    ->can('export', PositionModel::class)
    ->name('positions.export.excel');
