<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Employee\Exports\EmployeeExport;
use App\Infrastructure\HRM\Employee\Persistence\EmployeeQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class EmployeeExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, EmployeeQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new EmployeeExport($queries->filtered($request->criteria())),
            'employees.xlsx',
        );
    }
}
