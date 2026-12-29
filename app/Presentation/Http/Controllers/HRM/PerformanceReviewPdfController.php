<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;
use App\Infrastructure\HRM\PerformanceReview\Persistence\PerformanceReviewQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Performance Review: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PerformanceReviewPdfController
{
    public function index(ListRequest $request, PerformanceReviewQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Performance Review List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PerformanceReviewModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('performance-reviews.pdf');
    }

    public function show(PerformanceReviewModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Performance Review #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('performance-reviews-'.$record->getKey().'.pdf');
    }
}
