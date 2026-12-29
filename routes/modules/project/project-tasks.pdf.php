<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;
use App\Presentation\Http\Controllers\Project\ProjectTaskPdfController;
use Illuminate\Support\Facades\Route;

Route::get('project-tasks/export/list-pdf', [ProjectTaskPdfController::class, 'index'])
    ->can('export', ProjectTaskModel::class)
    ->name('project-tasks.export.pdf');

Route::get('project-tasks/{record}/pdf', [ProjectTaskPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('project-tasks.pdf');
