<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;
use App\Presentation\Http\Controllers\Project\ProjectMilestoneExportController;
use Illuminate\Support\Facades\Route;

Route::get('project-milestones/export/excel', ProjectMilestoneExportController::class)
    ->can('export', ProjectMilestoneModel::class)
    ->name('project-milestones.export.excel');
