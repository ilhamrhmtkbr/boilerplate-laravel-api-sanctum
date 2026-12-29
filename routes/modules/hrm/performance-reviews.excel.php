<?php

declare(strict_types=1);

use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;
use App\Presentation\Http\Controllers\HRM\PerformanceReviewExportController;
use Illuminate\Support\Facades\Route;

Route::get('performance-reviews/export/excel', PerformanceReviewExportController::class)
    ->can('export', PerformanceReviewModel::class)
    ->name('performance-reviews.export.excel');
