<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\StockMovement\Exports\StockMovementExport;
use App\Infrastructure\Inventory\StockMovement\Persistence\StockMovementQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class StockMovementExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, StockMovementQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new StockMovementExport($queries->filtered($request->criteria())),
            'stock-movements.xlsx',
        );
    }
}
