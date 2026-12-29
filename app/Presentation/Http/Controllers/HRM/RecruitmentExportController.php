<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Recruitment\Exports\RecruitmentExport;
use App\Infrastructure\HRM\Recruitment\Persistence\RecruitmentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class RecruitmentExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, RecruitmentQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new RecruitmentExport($queries->filtered($request->criteria())),
            'recruitments.xlsx',
        );
    }
}
