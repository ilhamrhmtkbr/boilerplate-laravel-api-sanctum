<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;
use App\Infrastructure\Finance\JournalEntry\Persistence\JournalEntryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Journal Entry: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class JournalEntryPdfController
{
    public function index(ListRequest $request, JournalEntryQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Journal Entry List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (JournalEntryModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('journal-entries.pdf');
    }

    public function show(JournalEntryModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Journal Entry #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('journal-entries-'.$record->getKey().'.pdf');
    }
}
