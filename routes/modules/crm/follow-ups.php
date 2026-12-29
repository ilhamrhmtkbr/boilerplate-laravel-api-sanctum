<?php

declare(strict_types=1);

use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;
use App\Presentation\Http\Controllers\CRM\FollowUpController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/crm (wajib login).
Route::prefix('follow-ups')->name('follow-ups.')->group(function (): void {
    Route::get('/', [FollowUpController::class, 'index'])
        ->can('viewAny', FollowUpModel::class)->name('index');
    Route::post('/', [FollowUpController::class, 'store'])
        ->can('create', FollowUpModel::class)->name('store');
    Route::get('{record}', [FollowUpController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [FollowUpController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [FollowUpController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
