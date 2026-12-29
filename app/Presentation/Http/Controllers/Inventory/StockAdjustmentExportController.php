<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\StockAdjustment\Exports\StockAdjustmentExport;
use App\Infrastructure\Inventory\StockAdjustment\Persistence\StockAdjustmentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class StockAdjustmentExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, StockAdjustmentQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new StockAdjustmentExport($queries->filtered($request->criteria())),
            'stock-adjustments.xlsx',
        );
    }
}
