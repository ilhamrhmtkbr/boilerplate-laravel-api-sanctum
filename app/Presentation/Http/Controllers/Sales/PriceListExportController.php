<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\PriceList\Exports\PriceListExport;
use App\Infrastructure\Sales\PriceList\Persistence\PriceListQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PriceListExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PriceListQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PriceListExport($queries->filtered($request->criteria())),
            'price-lists.xlsx',
        );
    }
}
