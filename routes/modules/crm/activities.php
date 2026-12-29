<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Activity\Models\ActivityModel;
use App\Presentation\Http\Controllers\CRM\ActivityController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/crm (wajib login).
Route::prefix('activities')->name('activities.')->group(function (): void {
    Route::get('/', [ActivityController::class, 'index'])
        ->can('viewAny', ActivityModel::class)->name('index');
    Route::post('/', [ActivityController::class, 'store'])
        ->can('create', ActivityModel::class)->name('store');
    Route::get('{record}', [ActivityController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ActivityController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ActivityController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
