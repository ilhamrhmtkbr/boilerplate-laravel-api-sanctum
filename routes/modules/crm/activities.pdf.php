<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Activity\Models\ActivityModel;
use App\Presentation\Http\Controllers\CRM\ActivityPdfController;
use Illuminate\Support\Facades\Route;

Route::get('activities/export/list-pdf', [ActivityPdfController::class, 'index'])
    ->can('export', ActivityModel::class)
    ->name('activities.export.pdf');

Route::get('activities/{record}/pdf', [ActivityPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('activities.pdf');
