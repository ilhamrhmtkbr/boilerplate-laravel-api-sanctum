<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Contract\Models\ContractModel;
use App\Presentation\Http\Controllers\HRM\ContractController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('contracts')->name('contracts.')->group(function (): void {
    Route::get('/', [ContractController::class, 'index'])
        ->can('viewAny', ContractModel::class)->name('index');
    Route::post('/', [ContractController::class, 'store'])
        ->can('create', ContractModel::class)->name('store');
    Route::get('{record}', [ContractController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ContractController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ContractController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
