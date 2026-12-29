<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Department\Models\DepartmentModel;
use App\Presentation\Http\Controllers\HRM\DepartmentExportController;
use Illuminate\Support\Facades\Route;

Route::get('departments/export/excel', DepartmentExportController::class)
    ->can('export', DepartmentModel::class)
    ->name('departments.export.excel');
