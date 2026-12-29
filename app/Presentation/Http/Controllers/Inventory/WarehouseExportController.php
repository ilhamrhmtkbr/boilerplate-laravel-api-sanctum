<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\Warehouse\Exports\WarehouseExport;
use App\Infrastructure\Inventory\Warehouse\Persistence\WarehouseQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class WarehouseExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, WarehouseQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new WarehouseExport($queries->filtered($request->criteria())),
            'warehouses.xlsx',
        );
    }
}
