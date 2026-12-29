<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\Quotation\Exports\QuotationExport;
use App\Infrastructure\Sales\Quotation\Persistence\QuotationQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class QuotationExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, QuotationQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new QuotationExport($queries->filtered($request->criteria())),
            'quotations.xlsx',
        );
    }
}
