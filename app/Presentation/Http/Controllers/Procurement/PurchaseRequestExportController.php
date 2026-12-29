<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseRequest\Exports\PurchaseRequestExport;
use App\Infrastructure\Procurement\PurchaseRequest\Persistence\PurchaseRequestQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PurchaseRequestExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PurchaseRequestQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseRequestExport($queries->filtered($request->criteria())),
            'purchase-requests.xlsx',
        );
    }
}
