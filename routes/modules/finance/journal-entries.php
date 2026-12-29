<?php

declare(strict_types=1);

use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;
use App\Presentation\Http\Controllers\Finance\JournalEntryController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/finance (wajib login).
Route::prefix('journal-entries')->name('journal-entries.')->group(function (): void {
    Route::get('/', [JournalEntryController::class, 'index'])
        ->can('viewAny', JournalEntryModel::class)->name('index');
    Route::post('/', [JournalEntryController::class, 'store'])
        ->can('create', JournalEntryModel::class)->name('store');
    Route::get('{record}', [JournalEntryController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [JournalEntryController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [JournalEntryController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
