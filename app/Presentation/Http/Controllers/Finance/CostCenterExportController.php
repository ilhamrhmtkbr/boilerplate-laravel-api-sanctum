<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\CostCenter\Exports\CostCenterExport;
use App\Infrastructure\Finance\CostCenter\Persistence\CostCenterQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class CostCenterExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, CostCenterQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new CostCenterExport($queries->filtered($request->criteria())),
            'cost-centers.xlsx',
        );
    }
}
