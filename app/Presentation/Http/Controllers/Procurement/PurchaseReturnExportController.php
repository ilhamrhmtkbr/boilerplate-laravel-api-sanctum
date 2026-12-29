<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseReturn\Exports\PurchaseReturnExport;
use App\Infrastructure\Procurement\PurchaseReturn\Persistence\PurchaseReturnQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PurchaseReturnExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PurchaseReturnQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseReturnExport($queries->filtered($request->criteria())),
            'purchase-returns.xlsx',
        );
    }
}
