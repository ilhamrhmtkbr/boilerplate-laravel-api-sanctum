<?php

declare(strict_types=1);

use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;
use App\Presentation\Http\Controllers\Finance\FiscalYearPdfController;
use Illuminate\Support\Facades\Route;

Route::get('fiscal-years/export/list-pdf', [FiscalYearPdfController::class, 'index'])
    ->can('export', FiscalYearModel::class)
    ->name('fiscal-years.export.pdf');

Route::get('fiscal-years/{record}/pdf', [FiscalYearPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('fiscal-years.pdf');
