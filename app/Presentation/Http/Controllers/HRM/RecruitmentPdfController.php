<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;
use App\Infrastructure\HRM\Recruitment\Persistence\RecruitmentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Recruitment: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class RecruitmentPdfController
{
    public function index(ListRequest $request, RecruitmentQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Recruitment List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (RecruitmentModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('recruitments.pdf');
    }

    public function show(RecruitmentModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Recruitment #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('recruitments-'.$record->getKey().'.pdf');
    }
}
