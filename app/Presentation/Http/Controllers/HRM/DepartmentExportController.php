<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Department\Exports\DepartmentExport;
use App\Infrastructure\HRM\Department\Persistence\DepartmentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class DepartmentExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, DepartmentQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new DepartmentExport($queries->filtered($request->criteria())),
            'departments.xlsx',
        );
    }
}
