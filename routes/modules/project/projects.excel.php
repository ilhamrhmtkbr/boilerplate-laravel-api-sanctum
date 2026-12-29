<?php

declare(strict_types=1);

use App\Infrastructure\Project\Project\Models\ProjectModel;
use App\Presentation\Http\Controllers\Project\ProjectExportController;
use Illuminate\Support\Facades\Route;

Route::get('projects/export/excel', ProjectExportController::class)
    ->can('export', ProjectModel::class)
    ->name('projects.export.excel');
