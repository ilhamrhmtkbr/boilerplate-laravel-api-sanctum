<?php

declare(strict_types=1);

use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;
use App\Presentation\Http\Controllers\Finance\ExpenseClaimPdfController;
use Illuminate\Support\Facades\Route;

Route::get('expense-claims/export/list-pdf', [ExpenseClaimPdfController::class, 'index'])
    ->can('export', ExpenseClaimModel::class)
    ->name('expense-claims.export.pdf');

Route::get('expense-claims/{record}/pdf', [ExpenseClaimPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('expense-claims.pdf');
