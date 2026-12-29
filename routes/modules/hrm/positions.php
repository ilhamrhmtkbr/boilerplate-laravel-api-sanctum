<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Position\Models\PositionModel;
use App\Presentation\Http\Controllers\HRM\PositionController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/hrm (wajib login).
Route::prefix('positions')->name('positions.')->group(function (): void {
    Route::get('/', [PositionController::class, 'index'])
        ->can('viewAny', PositionModel::class)->name('index');
    Route::post('/', [PositionController::class, 'store'])
        ->can('create', PositionModel::class)->name('store');
    Route::get('{record}', [PositionController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PositionController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PositionController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
