<?php

declare(strict_types=1);

use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;
use App\Presentation\Http\Controllers\Finance\BankAccountPdfController;
use Illuminate\Support\Facades\Route;

Route::get('bank-accounts/export/list-pdf', [BankAccountPdfController::class, 'index'])
    ->can('export', BankAccountModel::class)
    ->name('bank-accounts.export.pdf');

Route::get('bank-accounts/{record}/pdf', [BankAccountPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('bank-accounts.pdf');
