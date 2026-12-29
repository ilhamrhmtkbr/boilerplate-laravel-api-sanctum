<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;
use App\Presentation\Http\Controllers\Accounting\TrialBalanceExportController;
use Illuminate\Support\Facades\Route;

Route::get('trial-balances/export/excel', TrialBalanceExportController::class)
    ->can('export', TrialBalanceModel::class)
    ->name('trial-balances.export.excel');
