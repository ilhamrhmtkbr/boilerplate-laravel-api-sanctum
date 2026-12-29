<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Account\Exports\AccountExport;
use App\Infrastructure\Finance\Account\Persistence\AccountQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AccountExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AccountQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AccountExport($queries->filtered($request->criteria())),
            'accounts.xlsx',
        );
    }
}
