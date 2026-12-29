<?php

declare(strict_types=1);

use App\Infrastructure\Finance\Account\Models\AccountModel;
use App\Presentation\Http\Controllers\Finance\AccountExportController;
use Illuminate\Support\Facades\Route;

Route::get('accounts/export/excel', AccountExportController::class)
    ->can('export', AccountModel::class)
    ->name('accounts.export.excel');
