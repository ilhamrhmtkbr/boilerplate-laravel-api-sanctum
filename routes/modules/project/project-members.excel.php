<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;
use App\Presentation\Http\Controllers\Project\ProjectMemberExportController;
use Illuminate\Support\Facades\Route;

Route::get('project-members/export/excel', ProjectMemberExportController::class)
    ->can('export', ProjectMemberModel::class)
    ->name('project-members.export.excel');
