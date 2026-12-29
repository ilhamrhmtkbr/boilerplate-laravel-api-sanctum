<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use App\Presentation\Http\Controllers\Project\ProjectTimesheetExportController;
use Illuminate\Support\Facades\Route;

Route::get('project-timesheets/export/excel', ProjectTimesheetExportController::class)
    ->can('export', ProjectTimesheetModel::class)
    ->name('project-timesheets.export.excel');
