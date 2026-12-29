<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Employee\Models\EmployeeModel;
use App\Presentation\Http\Controllers\HRM\EmployeeExportController;
use Illuminate\Support\Facades\Route;

Route::get('employees/export/excel', EmployeeExportController::class)
    ->can('export', EmployeeModel::class)
    ->name('employees.export.excel');
