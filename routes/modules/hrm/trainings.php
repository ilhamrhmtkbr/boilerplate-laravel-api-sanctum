<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Training\Models\TrainingModel;
use App\Presentation\Http\Controllers\HRM\TrainingController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('trainings')->name('trainings.')->group(function (): void {
    Route::get('/', [TrainingController::class, 'index'])
        ->can('viewAny', TrainingModel::class)->name('index');
    Route::post('/', [TrainingController::class, 'store'])
        ->can('create', TrainingModel::class)->name('store');
    Route::get('{record}', [TrainingController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [TrainingController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [TrainingController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
