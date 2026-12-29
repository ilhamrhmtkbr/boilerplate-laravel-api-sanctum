<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;
use App\Presentation\Http\Controllers\Project\ProjectMemberPdfController;
use Illuminate\Support\Facades\Route;

Route::get('project-members/export/list-pdf', [ProjectMemberPdfController::class, 'index'])
    ->can('export', ProjectMemberModel::class)
    ->name('project-members.export.pdf');

Route::get('project-members/{record}/pdf', [ProjectMemberPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('project-members.pdf');
