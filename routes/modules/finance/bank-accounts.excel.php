<?php

declare(strict_types=1);

use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;
use App\Presentation\Http\Controllers\Finance\BankAccountExportController;
use Illuminate\Support\Facades\Route;

Route::get('bank-accounts/export/excel', BankAccountExportController::class)
    ->can('export', BankAccountModel::class)
    ->name('bank-accounts.export.excel');
