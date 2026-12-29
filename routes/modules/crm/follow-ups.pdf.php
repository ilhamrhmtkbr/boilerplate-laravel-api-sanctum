<?php

declare(strict_types=1);

use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;
use App\Presentation\Http\Controllers\CRM\FollowUpPdfController;
use Illuminate\Support\Facades\Route;

Route::get('follow-ups/export/list-pdf', [FollowUpPdfController::class, 'index'])
    ->can('export', FollowUpModel::class)
    ->name('follow-ups.export.pdf');

Route::get('follow-ups/{record}/pdf', [FollowUpPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('follow-ups.pdf');
