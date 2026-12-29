<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Payroll\Exports\PayrollExport;
use App\Infrastructure\HRM\Payroll\Persistence\PayrollQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PayrollExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PayrollQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PayrollExport($queries->filtered($request->criteria())),
            'payrolls.xlsx',
        );
    }
}
