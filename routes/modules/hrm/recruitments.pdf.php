<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;
use App\Presentation\Http\Controllers\HRM\RecruitmentPdfController;
use Illuminate\Support\Facades\Route;

Route::get('recruitments/export/list-pdf', [RecruitmentPdfController::class, 'index'])
    ->can('export', RecruitmentModel::class)
    ->name('recruitments.export.pdf');

Route::get('recruitments/{record}/pdf', [RecruitmentPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('recruitments.pdf');
