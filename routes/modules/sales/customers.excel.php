<?php

declare(strict_types=1);

use App\Infrastructure\Sales\Customer\Models\CustomerModel;
use App\Presentation\Http\Controllers\Sales\CustomerExportController;
use Illuminate\Support\Facades\Route;

Route::get('customers/export/excel', CustomerExportController::class)
    ->can('export', CustomerModel::class)
    ->name('customers.export.excel');
