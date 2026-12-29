<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Department\Models\DepartmentModel;
use App\Presentation\Http\Controllers\HRM\DepartmentController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('departments')->name('departments.')->group(function (): void {
    Route::get('/', [DepartmentController::class, 'index'])
        ->can('viewAny', DepartmentModel::class)->name('index');
    Route::post('/', [DepartmentController::class, 'store'])
        ->can('create', DepartmentModel::class)->name('store');
    Route::get('{record}', [DepartmentController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [DepartmentController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [DepartmentController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
