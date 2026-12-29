<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;
use App\Presentation\Http\Controllers\Procurement\VendorEvaluationExportController;
use Illuminate\Support\Facades\Route;

Route::get('vendor-evaluations/export/excel', VendorEvaluationExportController::class)
    ->can('export', VendorEvaluationModel::class)
    ->name('vendor-evaluations.export.excel');
