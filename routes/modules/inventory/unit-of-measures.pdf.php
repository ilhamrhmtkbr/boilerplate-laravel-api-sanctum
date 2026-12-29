<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;
use App\Presentation\Http\Controllers\Inventory\UnitOfMeasurePdfController;
use Illuminate\Support\Facades\Route;

Route::get('unit-of-measures/export/list-pdf', [UnitOfMeasurePdfController::class, 'index'])
    ->can('export', UnitOfMeasureModel::class)
    ->name('unit-of-measures.export.pdf');

Route::get('unit-of-measures/{record}/pdf', [UnitOfMeasurePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('unit-of-measures.pdf');
