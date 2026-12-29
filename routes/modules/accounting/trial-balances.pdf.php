<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;
use App\Presentation\Http\Controllers\Accounting\TrialBalancePdfController;
use Illuminate\Support\Facades\Route;

Route::get('trial-balances/export/list-pdf', [TrialBalancePdfController::class, 'index'])
    ->can('export', TrialBalanceModel::class)
    ->name('trial-balances.export.pdf');

Route::get('trial-balances/{record}/pdf', [TrialBalancePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('trial-balances.pdf');
