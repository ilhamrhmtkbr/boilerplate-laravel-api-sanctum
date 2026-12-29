<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\DeliveryOrder\Exports\DeliveryOrderExport;
use App\Infrastructure\Sales\DeliveryOrder\Persistence\DeliveryOrderQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class DeliveryOrderExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, DeliveryOrderQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new DeliveryOrderExport($queries->filtered($request->criteria())),
            'delivery-orders.xlsx',
        );
    }
}
