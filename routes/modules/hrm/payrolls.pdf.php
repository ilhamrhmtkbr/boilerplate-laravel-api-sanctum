<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Payroll\Models\PayrollModel;
use App\Presentation\Http\Controllers\HRM\PayrollPdfController;
use Illuminate\Support\Facades\Route;

Route::get('payrolls/export/list-pdf', [PayrollPdfController::class, 'index'])
    ->can('export', PayrollModel::class)
    ->name('payrolls.export.pdf');

Route::get('payrolls/{record}/pdf', [PayrollPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('payrolls.pdf');
