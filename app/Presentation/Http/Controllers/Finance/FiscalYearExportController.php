<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\FiscalYear\Exports\FiscalYearExport;
use App\Infrastructure\Finance\FiscalYear\Persistence\FiscalYearQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class FiscalYearExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, FiscalYearQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new FiscalYearExport($queries->filtered($request->criteria())),
            'fiscal-years.xlsx',
        );
    }
}
