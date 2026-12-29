<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Payslip\Exports\PayslipExport;
use App\Infrastructure\HRM\Payslip\Persistence\PayslipQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PayslipExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PayslipQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PayslipExport($queries->filtered($request->criteria())),
            'payslips.xlsx',
        );
    }
}
