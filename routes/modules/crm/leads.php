<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Lead\Models\LeadModel;
use App\Presentation\Http\Controllers\CRM\LeadController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/crm (wajib login).
Route::prefix('leads')->name('leads.')->group(function (): void {
    Route::get('/', [LeadController::class, 'index'])
        ->can('viewAny', LeadModel::class)->name('index');
    Route::post('/', [LeadController::class, 'store'])
        ->can('create', LeadModel::class)->name('store');
    Route::get('{record}', [LeadController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [LeadController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [LeadController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
