<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\SalesOrder\Exports\SalesOrderExport;
use App\Infrastructure\Sales\SalesOrder\Persistence\SalesOrderQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class SalesOrderExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, SalesOrderQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new SalesOrderExport($queries->filtered($request->criteria())),
            'sales-orders.xlsx',
        );
    }
}
