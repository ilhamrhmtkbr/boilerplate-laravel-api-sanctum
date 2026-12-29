<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Invoice\Exports\InvoiceExport;
use App\Infrastructure\Finance\Invoice\Persistence\InvoiceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class InvoiceExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, InvoiceQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new InvoiceExport($queries->filtered($request->criteria())),
            'invoices.xlsx',
        );
    }
}
