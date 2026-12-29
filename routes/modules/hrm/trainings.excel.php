<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Training\Models\TrainingModel;
use App\Presentation\Http\Controllers\HRM\TrainingExportController;
use Illuminate\Support\Facades\Route;

Route::get('trainings/export/excel', TrainingExportController::class)
    ->can('export', TrainingModel::class)
    ->name('trainings.export.excel');
