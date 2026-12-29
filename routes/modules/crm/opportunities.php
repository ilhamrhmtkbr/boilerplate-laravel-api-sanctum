<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;
use App\Presentation\Http\Controllers\CRM\OpportunityController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/crm (wajib login).
Route::prefix('opportunities')->name('opportunities.')->group(function (): void {
    Route::get('/', [OpportunityController::class, 'index'])
        ->can('viewAny', OpportunityModel::class)->name('index');
    Route::post('/', [OpportunityController::class, 'store'])
        ->can('create', OpportunityModel::class)->name('store');
    Route::get('{record}', [OpportunityController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [OpportunityController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [OpportunityController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
