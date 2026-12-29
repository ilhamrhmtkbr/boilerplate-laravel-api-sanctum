<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;
use App\Presentation\Http\Controllers\Project\ProjectTaskExportController;
use Illuminate\Support\Facades\Route;

Route::get('project-tasks/export/excel', ProjectTaskExportController::class)
    ->can('export', ProjectTaskModel::class)
    ->name('project-tasks.export.excel');
