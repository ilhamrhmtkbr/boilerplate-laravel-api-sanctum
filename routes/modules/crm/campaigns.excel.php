<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Campaign\Models\CampaignModel;
use App\Presentation\Http\Controllers\CRM\CampaignExportController;
use Illuminate\Support\Facades\Route;

Route::get('campaigns/export/excel', CampaignExportController::class)
    ->can('export', CampaignModel::class)
    ->name('campaigns.export.excel');
