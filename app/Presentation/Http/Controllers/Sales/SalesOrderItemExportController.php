<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\SalesOrderItem\Exports\SalesOrderItemExport;
use App\Infrastructure\Sales\SalesOrderItem\Persistence\SalesOrderItemQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class SalesOrderItemExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, SalesOrderItemQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new SalesOrderItemExport($queries->filtered($request->criteria())),
            'sales-order-items.xlsx',
        );
    }
}
