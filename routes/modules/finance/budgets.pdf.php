<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Budget\Models\BudgetModel;
use App\Presentation\Http\Controllers\Finance\BudgetPdfController;
use Illuminate\Support\Facades\Route;

Route::get('budgets/export/list-pdf', [BudgetPdfController::class, 'index'])
    ->can('export', BudgetModel::class)
    ->name('budgets.export.pdf');

Route::get('budgets/{record}/pdf', [BudgetPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('budgets.pdf');
