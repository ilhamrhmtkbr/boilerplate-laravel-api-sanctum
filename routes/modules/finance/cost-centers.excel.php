<?php

declare(strict_types=1);

use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;
use App\Presentation\Http\Controllers\Finance\CostCenterExportController;
use Illuminate\Support\Facades\Route;

Route::get('cost-centers/export/excel', CostCenterExportController::class)
    ->can('export', CostCenterModel::class)
    ->name('cost-centers.export.excel');
