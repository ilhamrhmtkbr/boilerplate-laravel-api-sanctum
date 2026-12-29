<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;
use App\Presentation\Http\Controllers\Procurement\VendorEvaluationPdfController;
use Illuminate\Support\Facades\Route;

Route::get('vendor-evaluations/export/list-pdf', [VendorEvaluationPdfController::class, 'index'])
    ->can('export', VendorEvaluationModel::class)
    ->name('vendor-evaluations.export.pdf');

Route::get('vendor-evaluations/{record}/pdf', [VendorEvaluationPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('vendor-evaluations.pdf');
