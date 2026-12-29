<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Lead\Models\LeadModel;
use App\Presentation\Http\Controllers\CRM\LeadExportController;
use Illuminate\Support\Facades\Route;

Route::get('leads/export/excel', LeadExportController::class)
    ->can('export', LeadModel::class)
    ->name('leads.export.excel');
