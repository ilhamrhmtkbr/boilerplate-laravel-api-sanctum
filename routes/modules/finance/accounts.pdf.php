<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Account\Models\AccountModel;
use App\Presentation\Http\Controllers\Finance\AccountPdfController;
use Illuminate\Support\Facades\Route;

Route::get('accounts/export/list-pdf', [AccountPdfController::class, 'index'])
    ->can('export', AccountModel::class)
    ->name('accounts.export.pdf');

Route::get('accounts/{record}/pdf', [AccountPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('accounts.pdf');
