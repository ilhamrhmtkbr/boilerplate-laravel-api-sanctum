<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Training\Models\TrainingModel;
use App\Infrastructure\HRM\Training\Persistence\TrainingQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Training: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class TrainingPdfController
{
    public function index(ListRequest $request, TrainingQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Training List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (TrainingModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('trainings.pdf');
    }

    public function show(TrainingModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Training #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('trainings-'.$record->getKey().'.pdf');
    }
}
