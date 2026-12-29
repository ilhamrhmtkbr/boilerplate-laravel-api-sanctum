<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;
use App\Presentation\Http\Controllers\Accounting\ClosingEntryPdfController;
use Illuminate\Support\Facades\Route;

Route::get('closing-entries/export/list-pdf', [ClosingEntryPdfController::class, 'index'])
    ->can('export', ClosingEntryModel::class)
    ->name('closing-entries.export.pdf');

Route::get('closing-entries/{record}/pdf', [ClosingEntryPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('closing-entries.pdf');
