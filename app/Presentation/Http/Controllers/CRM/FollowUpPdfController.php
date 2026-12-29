<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;
use App\Infrastructure\CRM\FollowUp\Persistence\FollowUpQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Follow Up: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class FollowUpPdfController
{
    public function index(ListRequest $request, FollowUpQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Follow Up List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (FollowUpModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('follow-ups.pdf');
    }

    public function show(FollowUpModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Follow Up #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('follow-ups-'.$record->getKey().'.pdf');
    }
}
