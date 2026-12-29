<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Leave\Models\LeaveModel;
use App\Presentation\Http\Controllers\HRM\LeaveController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('leaves')->name('leaves.')->group(function (): void {
    Route::get('/', [LeaveController::class, 'index'])
        ->can('viewAny', LeaveModel::class)->name('index');
    Route::post('/', [LeaveController::class, 'store'])
        ->can('create', LeaveModel::class)->name('store');
    Route::get('{record}', [LeaveController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [LeaveController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [LeaveController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
