<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;
use App\Presentation\Http\Controllers\Project\ProjectMilestonePdfController;
use Illuminate\Support\Facades\Route;

Route::get('project-milestones/export/list-pdf', [ProjectMilestonePdfController::class, 'index'])
    ->can('export', ProjectMilestoneModel::class)
    ->name('project-milestones.export.pdf');

Route::get('project-milestones/{record}/pdf', [ProjectMilestonePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('project-milestones.pdf');
