<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectTimesheet\Exports\ProjectTimesheetExport;
use App\Infrastructure\Project\ProjectTimesheet\Persistence\ProjectTimesheetQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ProjectTimesheetExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ProjectTimesheetQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ProjectTimesheetExport($queries->filtered($request->criteria())),
            'project-timesheets.xlsx',
        );
    }
}
