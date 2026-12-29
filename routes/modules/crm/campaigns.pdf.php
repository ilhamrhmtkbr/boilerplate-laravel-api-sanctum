<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Campaign\Models\CampaignModel;
use App\Presentation\Http\Controllers\CRM\CampaignPdfController;
use Illuminate\Support\Facades\Route;

Route::get('campaigns/export/list-pdf', [CampaignPdfController::class, 'index'])
    ->can('export', CampaignModel::class)
    ->name('campaigns.export.pdf');

Route::get('campaigns/{record}/pdf', [CampaignPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('campaigns.pdf');
