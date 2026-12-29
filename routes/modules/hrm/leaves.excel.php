<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Leave\Models\LeaveModel;
use App\Presentation\Http\Controllers\HRM\LeaveExportController;
use Illuminate\Support\Facades\Route;

Route::get('leaves/export/excel', LeaveExportController::class)
    ->can('export', LeaveModel::class)
    ->name('leaves.export.excel');
