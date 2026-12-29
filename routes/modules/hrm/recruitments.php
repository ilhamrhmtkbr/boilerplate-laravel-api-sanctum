<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;
use App\Presentation\Http\Controllers\HRM\RecruitmentController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('recruitments')->name('recruitments.')->group(function (): void {
    Route::get('/', [RecruitmentController::class, 'index'])
        ->can('viewAny', RecruitmentModel::class)->name('index');
    Route::post('/', [RecruitmentController::class, 'store'])
        ->can('create', RecruitmentModel::class)->name('store');
    Route::get('{record}', [RecruitmentController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [RecruitmentController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [RecruitmentController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
