<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Payslip\Models\PayslipModel;
use App\Presentation\Http\Controllers\HRM\PayslipPdfController;
use Illuminate\Support\Facades\Route;

Route::get('payslips/export/list-pdf', [PayslipPdfController::class, 'index'])
    ->can('export', PayslipModel::class)
    ->name('payslips.export.pdf');

Route::get('payslips/{record}/pdf', [PayslipPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('payslips.pdf');
