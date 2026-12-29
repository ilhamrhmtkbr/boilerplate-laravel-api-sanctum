<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Employee\Models\EmployeeModel;
use App\Presentation\Http\Controllers\HRM\EmployeeController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('employees')->name('employees.')->group(function (): void {
    Route::get('/', [EmployeeController::class, 'index'])
        ->can('viewAny', EmployeeModel::class)->name('index');
    Route::post('/', [EmployeeController::class, 'store'])
        ->can('create', EmployeeModel::class)->name('store');
    Route::get('{record}', [EmployeeController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [EmployeeController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [EmployeeController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
