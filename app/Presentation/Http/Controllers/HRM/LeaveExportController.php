<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Leave\Exports\LeaveExport;
use App\Infrastructure\HRM\Leave\Persistence\LeaveQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class LeaveExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, LeaveQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new LeaveExport($queries->filtered($request->criteria())),
            'leaves.xlsx',
        );
    }
}
