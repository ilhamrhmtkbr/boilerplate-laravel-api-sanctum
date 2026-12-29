<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;
use App\Presentation\Http\Controllers\Accounting\ClosingEntryController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/accounting (wajib login).
Route::prefix('closing-entries')->name('closing-entries.')->group(function (): void {
    Route::get('/', [ClosingEntryController::class, 'index'])
        ->can('viewAny', ClosingEntryModel::class)->name('index');
    Route::post('/', [ClosingEntryController::class, 'store'])
        ->can('create', ClosingEntryModel::class)->name('store');
    Route::get('{record}', [ClosingEntryController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ClosingEntryController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ClosingEntryController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
