<?php

declare(strict_types=1);

use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;
use App\Presentation\Http\Controllers\Finance\ExpenseClaimExportController;
use Illuminate\Support\Facades\Route;

Route::get('expense-claims/export/excel', ExpenseClaimExportController::class)
    ->can('export', ExpenseClaimModel::class)
    ->name('expense-claims.export.excel');
