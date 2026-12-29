<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Campaign\Models\CampaignModel;
use App\Presentation\Http\Controllers\CRM\CampaignController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/crm (wajib login).
Route::prefix('campaigns')->name('campaigns.')->group(function (): void {
    Route::get('/', [CampaignController::class, 'index'])
        ->can('viewAny', CampaignModel::class)->name('index');
    Route::post('/', [CampaignController::class, 'store'])
        ->can('create', CampaignModel::class)->name('store');
    Route::get('{record}', [CampaignController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [CampaignController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [CampaignController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
