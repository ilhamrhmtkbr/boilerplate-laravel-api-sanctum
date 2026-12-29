<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\StockOpname\Exports\StockOpnameExport;
use App\Infrastructure\Inventory\StockOpname\Persistence\StockOpnameQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class StockOpnameExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, StockOpnameQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new StockOpnameExport($queries->filtered($request->criteria())),
            'stock-opnames.xlsx',
        );
    }
}
