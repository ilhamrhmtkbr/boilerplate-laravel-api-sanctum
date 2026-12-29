<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\PerformanceReview\Exports\PerformanceReviewExport;
use App\Infrastructure\HRM\PerformanceReview\Persistence\PerformanceReviewQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PerformanceReviewExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PerformanceReviewQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PerformanceReviewExport($queries->filtered($request->criteria())),
            'performance-reviews.xlsx',
        );
    }
}
