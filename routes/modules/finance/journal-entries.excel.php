<?php

declare(strict_types=1);

use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;
use App\Presentation\Http\Controllers\Finance\JournalEntryExportController;
use Illuminate\Support\Facades\Route;

Route::get('journal-entries/export/excel', JournalEntryExportController::class)
    ->can('export', JournalEntryModel::class)
    ->name('journal-entries.export.excel');
