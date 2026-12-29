<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseOrder\Exports\PurchaseOrderExport;
use App\Infrastructure\Procurement\PurchaseOrder\Persistence\PurchaseOrderQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PurchaseOrderExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PurchaseOrderQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseOrderExport($queries->filtered($request->criteria())),
            'purchase-orders.xlsx',
        );
    }
}
