<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Currency\Exports\CurrencyExport;
use App\Infrastructure\Finance\Currency\Persistence\CurrencyQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class CurrencyExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, CurrencyQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new CurrencyExport($queries->filtered($request->criteria())),
            'currencies.xlsx',
        );
    }
}
