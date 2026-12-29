<?php

declare(strict_types=1);

use App\Infrastructure\Project\Project\Models\ProjectModel;
use App\Presentation\Http\Controllers\Project\ProjectController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/project (wajib login).
Route::prefix('projects')->name('projects.')->group(function (): void {
    Route::get('/', [ProjectController::class, 'index'])
        ->can('viewAny', ProjectModel::class)->name('index');
    Route::post('/', [ProjectController::class, 'store'])
        ->can('create', ProjectModel::class)->name('store');
    Route::get('{record}', [ProjectController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ProjectController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ProjectController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
