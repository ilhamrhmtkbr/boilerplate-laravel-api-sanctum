<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;
use App\Presentation\Http\Controllers\HRM\RecruitmentExportController;
use Illuminate\Support\Facades\Route;

Route::get('recruitments/export/excel', RecruitmentExportController::class)
    ->can('export', RecruitmentModel::class)
    ->name('recruitments.export.excel');
