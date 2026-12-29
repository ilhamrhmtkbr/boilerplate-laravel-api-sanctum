<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;
use App\Infrastructure\Accounting\ClosingEntry\Persistence\ClosingEntryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Closing Entry: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ClosingEntryPdfController
{
    public function index(ListRequest $request, ClosingEntryQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Closing Entry List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ClosingEntryModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('closing-entries.pdf');
    }

    public function show(ClosingEntryModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Closing Entry #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('closing-entries-'.$record->getKey().'.pdf');
    }
}
