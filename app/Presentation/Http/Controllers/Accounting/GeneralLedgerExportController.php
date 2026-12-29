<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\GeneralLedger\Exports\GeneralLedgerExport;
use App\Infrastructure\Accounting\GeneralLedger\Persistence\GeneralLedgerQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class GeneralLedgerExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, GeneralLedgerQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new GeneralLedgerExport($queries->filtered($request->criteria())),
            'general-ledgers.xlsx',
        );
    }
}
