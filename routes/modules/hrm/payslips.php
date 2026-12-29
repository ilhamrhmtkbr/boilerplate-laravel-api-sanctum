<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Payslip\Models\PayslipModel;
use App\Presentation\Http\Controllers\HRM\PayslipController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('payslips')->name('payslips.')->group(function (): void {
    Route::get('/', [PayslipController::class, 'index'])
        ->can('viewAny', PayslipModel::class)->name('index');
    Route::post('/', [PayslipController::class, 'store'])
        ->can('create', PayslipModel::class)->name('store');
    Route::get('{record}', [PayslipController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PayslipController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PayslipController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
