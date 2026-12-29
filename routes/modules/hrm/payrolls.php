<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Payroll\Models\PayrollModel;
use App\Presentation\Http\Controllers\HRM\PayrollController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('payrolls')->name('payrolls.')->group(function (): void {
    Route::get('/', [PayrollController::class, 'index'])
        ->can('viewAny', PayrollModel::class)->name('index');
    Route::post('/', [PayrollController::class, 'store'])
        ->can('create', PayrollModel::class)->name('store');
    Route::get('{record}', [PayrollController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PayrollController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PayrollController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
