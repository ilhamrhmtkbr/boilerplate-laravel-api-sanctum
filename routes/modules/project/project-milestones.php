<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;
use App\Presentation\Http\Controllers\Project\ProjectMilestoneController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/project (wajib login).
Route::prefix('project-milestones')->name('project-milestones.')->group(function (): void {
    Route::get('/', [ProjectMilestoneController::class, 'index'])
        ->can('viewAny', ProjectMilestoneModel::class)->name('index');
    Route::post('/', [ProjectMilestoneController::class, 'store'])
        ->can('create', ProjectMilestoneModel::class)->name('store');
    Route::get('{record}', [ProjectMilestoneController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ProjectMilestoneController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ProjectMilestoneController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
