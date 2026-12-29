<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Payroll\Models\PayrollModel;
use App\Presentation\Http\Controllers\HRM\PayrollExportController;
use Illuminate\Support\Facades\Route;

Route::get('payrolls/export/excel', PayrollExportController::class)
    ->can('export', PayrollModel::class)
    ->name('payrolls.export.excel');
