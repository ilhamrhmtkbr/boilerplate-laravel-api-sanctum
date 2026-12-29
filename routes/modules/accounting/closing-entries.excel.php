<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;
use App\Presentation\Http\Controllers\Accounting\ClosingEntryExportController;
use Illuminate\Support\Facades\Route;

Route::get('closing-entries/export/excel', ClosingEntryExportController::class)
    ->can('export', ClosingEntryModel::class)
    ->name('closing-entries.export.excel');
