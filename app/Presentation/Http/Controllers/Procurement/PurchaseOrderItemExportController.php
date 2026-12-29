<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseOrderItem\Exports\PurchaseOrderItemExport;
use App\Infrastructure\Procurement\PurchaseOrderItem\Persistence\PurchaseOrderItemQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PurchaseOrderItemExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PurchaseOrderItemQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseOrderItemExport($queries->filtered($request->criteria())),
            'purchase-order-items.xlsx',
        );
    }
}
