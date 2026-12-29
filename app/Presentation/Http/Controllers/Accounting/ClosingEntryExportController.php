<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\ClosingEntry\Exports\ClosingEntryExport;
use App\Infrastructure\Accounting\ClosingEntry\Persistence\ClosingEntryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ClosingEntryExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ClosingEntryQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ClosingEntryExport($queries->filtered($request->criteria())),
            'closing-entries.xlsx',
        );
    }
}
