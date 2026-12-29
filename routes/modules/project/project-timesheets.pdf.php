<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use App\Presentation\Http\Controllers\Project\ProjectTimesheetPdfController;
use Illuminate\Support\Facades\Route;

Route::get('project-timesheets/export/list-pdf', [ProjectTimesheetPdfController::class, 'index'])
    ->can('export', ProjectTimesheetModel::class)
    ->name('project-timesheets.export.pdf');

Route::get('project-timesheets/{record}/pdf', [ProjectTimesheetPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('project-timesheets.pdf');
