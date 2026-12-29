<?php

declare(strict_types=1);

use App\Infrastructure\Project\Project\Models\ProjectModel;
use App\Presentation\Http\Controllers\Project\ProjectPdfController;
use Illuminate\Support\Facades\Route;

Route::get('projects/export/list-pdf', [ProjectPdfController::class, 'index'])
    ->can('export', ProjectModel::class)
    ->name('projects.export.pdf');

Route::get('projects/{record}/pdf', [ProjectPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('projects.pdf');
