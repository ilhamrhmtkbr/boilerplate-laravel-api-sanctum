<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectTask\Exports\ProjectTaskExport;
use App\Infrastructure\Project\ProjectTask\Persistence\ProjectTaskQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ProjectTaskExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ProjectTaskQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ProjectTaskExport($queries->filtered($request->criteria())),
            'project-tasks.xlsx',
        );
    }
}
