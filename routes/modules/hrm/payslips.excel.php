<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Payslip\Models\PayslipModel;
use App\Presentation\Http\Controllers\HRM\PayslipExportController;
use Illuminate\Support\Facades\Route;

Route::get('payslips/export/excel', PayslipExportController::class)
    ->can('export', PayslipModel::class)
    ->name('payslips.export.excel');
