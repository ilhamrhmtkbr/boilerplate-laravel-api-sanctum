<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\JournalEntry\Exports\JournalEntryExport;
use App\Infrastructure\Finance\JournalEntry\Persistence\JournalEntryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class JournalEntryExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, JournalEntryQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new JournalEntryExport($queries->filtered($request->criteria())),
            'journal-entries.xlsx',
        );
    }
}
