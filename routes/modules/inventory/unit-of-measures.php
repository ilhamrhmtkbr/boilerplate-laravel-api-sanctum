<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;
use App\Presentation\Http\Controllers\Inventory\UnitOfMeasureController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/inventory (wajib login).
Route::prefix('unit-of-measures')->name('unit-of-measures.')->group(function (): void {
    Route::get('/', [UnitOfMeasureController::class, 'index'])
        ->can('viewAny', UnitOfMeasureModel::class)->name('index');
    Route::post('/', [UnitOfMeasureController::class, 'store'])
        ->can('create', UnitOfMeasureModel::class)->name('store');
    Route::get('{record}', [UnitOfMeasureController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [UnitOfMeasureController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [UnitOfMeasureController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
