<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;
use App\Presentation\Http\Controllers\CRM\OpportunityPdfController;
use Illuminate\Support\Facades\Route;

Route::get('opportunities/export/list-pdf', [OpportunityPdfController::class, 'index'])
    ->can('export', OpportunityModel::class)
    ->name('opportunities.export.pdf');

Route::get('opportunities/{record}/pdf', [OpportunityPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('opportunities.pdf');
