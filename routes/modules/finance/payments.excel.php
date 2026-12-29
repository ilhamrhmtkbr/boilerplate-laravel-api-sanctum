<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Payment\Models\PaymentModel;
use App\Presentation\Http\Controllers\Finance\PaymentExportController;
use Illuminate\Support\Facades\Route;

Route::get('payments/export/excel', PaymentExportController::class)
    ->can('export', PaymentModel::class)
    ->name('payments.export.excel');
