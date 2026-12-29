<?php

declare(strict_types=1);

use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;
use App\Presentation\Http\Controllers\CRM\FollowUpExportController;
use Illuminate\Support\Facades\Route;

Route::get('follow-ups/export/excel', FollowUpExportController::class)
    ->can('export', FollowUpModel::class)
    ->name('follow-ups.export.excel');
