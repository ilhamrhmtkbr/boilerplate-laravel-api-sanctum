<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;
use App\Presentation\Http\Controllers\HRM\AttendanceController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('attendances')->name('attendances.')->group(function (): void {
    Route::get('/', [AttendanceController::class, 'index'])
        ->can('viewAny', AttendanceModel::class)->name('index');
    Route::post('/', [AttendanceController::class, 'store'])
        ->can('create', AttendanceModel::class)->name('store');
    Route::get('{record}', [AttendanceController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [AttendanceController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [AttendanceController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
