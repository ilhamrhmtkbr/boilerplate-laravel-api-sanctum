<?php

declare(strict_types=1);

use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;
use App\Presentation\Http\Controllers\Finance\CostCenterPdfController;
use Illuminate\Support\Facades\Route;

Route::get('cost-centers/export/list-pdf', [CostCenterPdfController::class, 'index'])
    ->can('export', CostCenterModel::class)
    ->name('cost-centers.export.pdf');

Route::get('cost-centers/{record}/pdf', [CostCenterPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('cost-centers.pdf');
