<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;
use App\Presentation\Http\Controllers\Accounting\GeneralLedgerExportController;
use Illuminate\Support\Facades\Route;

Route::get('general-ledgers/export/excel', GeneralLedgerExportController::class)
    ->can('export', GeneralLedgerModel::class)
    ->name('general-ledgers.export.excel');
