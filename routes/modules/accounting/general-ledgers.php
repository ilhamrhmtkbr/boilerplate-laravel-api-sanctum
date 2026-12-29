<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;
use App\Presentation\Http\Controllers\Accounting\GeneralLedgerController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/accounting (wajib login).
Route::prefix('general-ledgers')->name('general-ledgers.')->group(function (): void {
    Route::get('/', [GeneralLedgerController::class, 'index'])
        ->can('viewAny', GeneralLedgerModel::class)->name('index');
    Route::post('/', [GeneralLedgerController::class, 'store'])
        ->can('create', GeneralLedgerModel::class)->name('store');
    Route::get('{record}', [GeneralLedgerController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [GeneralLedgerController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [GeneralLedgerController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
