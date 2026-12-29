<?php

declare(strict_types=1);

use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use App\Presentation\Http\Controllers\Project\ProjectTimesheetController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/project (wajib login).
Route::prefix('project-timesheets')->name('project-timesheets.')->group(function (): void {
    Route::get('/', [ProjectTimesheetController::class, 'index'])
        ->can('viewAny', ProjectTimesheetModel::class)->name('index');
    Route::post('/', [ProjectTimesheetController::class, 'store'])
        ->can('create', ProjectTimesheetModel::class)->name('store');
    Route::get('{record}', [ProjectTimesheetController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ProjectTimesheetController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ProjectTimesheetController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
