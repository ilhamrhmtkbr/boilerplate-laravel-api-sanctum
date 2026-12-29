<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Activity\Models\ActivityModel;
use App\Presentation\Http\Controllers\CRM\ActivityExportController;
use Illuminate\Support\Facades\Route;

Route::get('activities/export/excel', ActivityExportController::class)
    ->can('export', ActivityModel::class)
    ->name('activities.export.excel');
