<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Lead\Models\LeadModel;
use App\Presentation\Http\Controllers\CRM\LeadPdfController;
use Illuminate\Support\Facades\Route;

Route::get('leads/export/list-pdf', [LeadPdfController::class, 'index'])
    ->can('export', LeadModel::class)
    ->name('leads.export.pdf');

Route::get('leads/{record}/pdf', [LeadPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('leads.pdf');
