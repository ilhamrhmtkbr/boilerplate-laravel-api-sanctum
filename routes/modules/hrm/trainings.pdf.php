<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Training\Models\TrainingModel;
use App\Presentation\Http\Controllers\HRM\TrainingPdfController;
use Illuminate\Support\Facades\Route;

Route::get('trainings/export/list-pdf', [TrainingPdfController::class, 'index'])
    ->can('export', TrainingModel::class)
    ->name('trainings.export.pdf');

Route::get('trainings/{record}/pdf', [TrainingPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('trainings.pdf');
