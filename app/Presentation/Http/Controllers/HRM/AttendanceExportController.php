<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Attendance\Exports\AttendanceExport;
use App\Infrastructure\HRM\Attendance\Persistence\AttendanceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AttendanceExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AttendanceQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AttendanceExport($queries->filtered($request->criteria())),
            'attendances.xlsx',
        );
    }
}
