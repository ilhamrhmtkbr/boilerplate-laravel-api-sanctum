<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Employee\Models\EmployeeModel;
use App\Presentation\Http\Controllers\HRM\EmployeePdfController;
use Illuminate\Support\Facades\Route;

Route::get('employees/export/list-pdf', [EmployeePdfController::class, 'index'])
    ->can('export', EmployeeModel::class)
    ->name('employees.export.pdf');

Route::get('employees/{record}/pdf', [EmployeePdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('employees.pdf');
