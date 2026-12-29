<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\TrialBalance\Exports\TrialBalanceExport;
use App\Infrastructure\Accounting\TrialBalance\Persistence\TrialBalanceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class TrialBalanceExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, TrialBalanceQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new TrialBalanceExport($queries->filtered($request->criteria())),
            'trial-balances.xlsx',
        );
    }
}
