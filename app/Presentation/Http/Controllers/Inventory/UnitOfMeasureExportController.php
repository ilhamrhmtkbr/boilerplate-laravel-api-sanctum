<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\UnitOfMeasure\Exports\UnitOfMeasureExport;
use App\Infrastructure\Inventory\UnitOfMeasure\Persistence\UnitOfMeasureQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class UnitOfMeasureExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, UnitOfMeasureQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new UnitOfMeasureExport($queries->filtered($request->criteria())),
            'unit-of-measures.xlsx',
        );
    }
}
