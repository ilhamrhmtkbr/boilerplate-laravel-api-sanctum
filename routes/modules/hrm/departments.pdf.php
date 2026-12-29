<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Department\Models\DepartmentModel;
use App\Presentation\Http\Controllers\HRM\DepartmentPdfController;
use Illuminate\Support\Facades\Route;

Route::get('departments/export/list-pdf', [DepartmentPdfController::class, 'index'])
    ->can('export', DepartmentModel::class)
    ->name('departments.export.pdf');

Route::get('departments/{record}/pdf', [DepartmentPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('departments.pdf');
