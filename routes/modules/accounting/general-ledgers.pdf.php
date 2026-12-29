<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;
use App\Presentation\Http\Controllers\Accounting\GeneralLedgerPdfController;
use Illuminate\Support\Facades\Route;

Route::get('general-ledgers/export/list-pdf', [GeneralLedgerPdfController::class, 'index'])
    ->can('export', GeneralLedgerModel::class)
    ->name('general-ledgers.export.pdf');

Route::get('general-ledgers/{record}/pdf', [GeneralLedgerPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('general-ledgers.pdf');
