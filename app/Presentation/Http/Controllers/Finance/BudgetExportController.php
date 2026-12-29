<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Budget\Exports\BudgetExport;
use App\Infrastructure\Finance\Budget\Persistence\BudgetQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class BudgetExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, BudgetQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new BudgetExport($queries->filtered($request->criteria())),
            'budgets.xlsx',
        );
    }
}
