<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;
use App\Presentation\Http\Controllers\CRM\OpportunityExportController;
use Illuminate\Support\Facades\Route;

Route::get('opportunities/export/excel', OpportunityExportController::class)
    ->can('export', OpportunityModel::class)
    ->name('opportunities.export.excel');
