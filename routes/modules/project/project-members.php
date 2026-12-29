<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;
use App\Presentation\Http\Controllers\Project\ProjectMemberController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/project (wajib login).
Route::prefix('project-members')->name('project-members.')->group(function (): void {
    Route::get('/', [ProjectMemberController::class, 'index'])
        ->can('viewAny', ProjectMemberModel::class)->name('index');
    Route::post('/', [ProjectMemberController::class, 'store'])
        ->can('create', ProjectMemberModel::class)->name('store');
    Route::get('{record}', [ProjectMemberController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ProjectMemberController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ProjectMemberController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
