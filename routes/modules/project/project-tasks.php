<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;
use App\Presentation\Http\Controllers\Project\ProjectTaskController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/project (wajib login).
Route::prefix('project-tasks')->name('project-tasks.')->group(function (): void {
    Route::get('/', [ProjectTaskController::class, 'index'])
        ->can('viewAny', ProjectTaskModel::class)->name('index');
    Route::post('/', [ProjectTaskController::class, 'store'])
        ->can('create', ProjectTaskModel::class)->name('store');
    Route::get('{record}', [ProjectTaskController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ProjectTaskController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ProjectTaskController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
