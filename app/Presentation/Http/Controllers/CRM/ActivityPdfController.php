<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Activity\Models\ActivityModel;
use App\Infrastructure\CRM\Activity\Persistence\ActivityQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Activity: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ActivityPdfController
{
    public function index(ListRequest $request, ActivityQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Activity List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ActivityModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('activities.pdf');
    }

    public function show(ActivityModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Activity #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('activities-'.$record->getKey().'.pdf');
    }
}
