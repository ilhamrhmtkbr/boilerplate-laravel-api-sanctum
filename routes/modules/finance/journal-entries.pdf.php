<?php

declare(strict_types=1);

use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;
use App\Presentation\Http\Controllers\Finance\JournalEntryPdfController;
use Illuminate\Support\Facades\Route;

Route::get('journal-entries/export/list-pdf', [JournalEntryPdfController::class, 'index'])
    ->can('export', JournalEntryModel::class)
    ->name('journal-entries.export.pdf');

Route::get('journal-entries/{record}/pdf', [JournalEntryPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('journal-entries.pdf');
