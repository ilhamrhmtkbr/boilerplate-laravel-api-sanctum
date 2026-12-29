<?php

declare(strict_types=1);

use App\Infrastructure\Sales\Customer\Models\CustomerModel;
use App\Presentation\Http\Controllers\Sales\CustomerPdfController;
use Illuminate\Support\Facades\Route;

Route::get('customers/export/list-pdf', [CustomerPdfController::class, 'index'])
    ->can('export', CustomerModel::class)
    ->name('customers.export.pdf');

Route::get('customers/{record}/pdf', [CustomerPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('customers.pdf');
