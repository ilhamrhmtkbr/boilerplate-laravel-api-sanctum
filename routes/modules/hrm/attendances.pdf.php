<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;
use App\Presentation\Http\Controllers\HRM\AttendancePdfController;
use Illuminate\Support\Facades\Route;

Route::get('attendances/export/list-pdf', [AttendancePdfController::class, 'index'])
    ->can('export', AttendanceModel::class)
    ->name('attendances.export.pdf');

Route::get('attendances/{record}/pdf', [AttendancePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('attendances.pdf');
