<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\ExpenseClaim\Exports\ExpenseClaimExport;
use App\Infrastructure\Finance\ExpenseClaim\Persistence\ExpenseClaimQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ExpenseClaimExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ExpenseClaimQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ExpenseClaimExport($queries->filtered($request->criteria())),
            'expense-claims.xlsx',
        );
    }
}
