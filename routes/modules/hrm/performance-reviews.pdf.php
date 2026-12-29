<?php

declare(strict_types=1);

use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;
use App\Presentation\Http\Controllers\HRM\PerformanceReviewPdfController;
use Illuminate\Support\Facades\Route;

Route::get('performance-reviews/export/list-pdf', [PerformanceReviewPdfController::class, 'index'])
    ->can('export', PerformanceReviewModel::class)
    ->name('performance-reviews.export.pdf');

Route::get('performance-reviews/{record}/pdf', [PerformanceReviewPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('performance-reviews.pdf');
