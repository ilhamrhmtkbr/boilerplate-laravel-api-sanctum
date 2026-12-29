<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\SalesReturn\Exports\SalesReturnExport;
use App\Infrastructure\Sales\SalesReturn\Persistence\SalesReturnQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class SalesReturnExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, SalesReturnQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new SalesReturnExport($queries->filtered($request->criteria())),
            'sales-returns.xlsx',
        );
    }
}
