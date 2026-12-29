<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Leave\Models\LeaveModel;
use App\Presentation\Http\Controllers\HRM\LeavePdfController;
use Illuminate\Support\Facades\Route;

Route::get('leaves/export/list-pdf', [LeavePdfController::class, 'index'])
    ->can('export', LeaveModel::class)
    ->name('leaves.export.pdf');

Route::get('leaves/{record}/pdf', [LeavePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('leaves.pdf');
