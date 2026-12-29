<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Payment\Models\PaymentModel;
use App\Presentation\Http\Controllers\Finance\PaymentPdfController;
use Illuminate\Support\Facades\Route;

Route::get('payments/export/list-pdf', [PaymentPdfController::class, 'index'])
    ->can('export', PaymentModel::class)
    ->name('payments.export.pdf');

Route::get('payments/{record}/pdf', [PaymentPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('payments.pdf');
