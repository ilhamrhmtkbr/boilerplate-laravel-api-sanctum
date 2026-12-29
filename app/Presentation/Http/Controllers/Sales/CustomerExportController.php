<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\Customer\Exports\CustomerExport;
use App\Infrastructure\Sales\Customer\Persistence\CustomerQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class CustomerExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, CustomerQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new CustomerExport($queries->filtered($request->criteria())),
            'customers.xlsx',
        );
    }
}
