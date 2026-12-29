<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Budget\Models\BudgetModel;
use App\Presentation\Http\Controllers\Finance\BudgetExportController;
use Illuminate\Support\Facades\Route;

Route::get('budgets/export/excel', BudgetExportController::class)
    ->can('export', BudgetModel::class)
    ->name('budgets.export.excel');
