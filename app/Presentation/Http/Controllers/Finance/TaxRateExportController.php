<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\TaxRate\Exports\TaxRateExport;
use App\Infrastructure\Finance\TaxRate\Persistence\TaxRateQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class TaxRateExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, TaxRateQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new TaxRateExport($queries->filtered($request->criteria())),
            'tax-rates.xlsx',
        );
    }
}
