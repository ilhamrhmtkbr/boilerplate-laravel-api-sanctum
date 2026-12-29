<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;
use App\Presentation\Http\Controllers\HRM\AttendanceExportController;
use Illuminate\Support\Facades\Route;

Route::get('attendances/export/excel', AttendanceExportController::class)
    ->can('export', AttendanceModel::class)
    ->name('attendances.export.excel');
