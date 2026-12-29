<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\BankAccount\Exports\BankAccountExport;
use App\Infrastructure\Finance\BankAccount\Persistence\BankAccountQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class BankAccountExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, BankAccountQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new BankAccountExport($queries->filtered($request->criteria())),
            'bank-accounts.xlsx',
        );
    }
}
