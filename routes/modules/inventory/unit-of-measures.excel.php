<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;
use App\Presentation\Http\Controllers\Inventory\UnitOfMeasureExportController;
use Illuminate\Support\Facades\Route;

Route::get('unit-of-measures/export/excel', UnitOfMeasureExportController::class)
    ->can('export', UnitOfMeasureModel::class)
    ->name('unit-of-measures.export.excel');
