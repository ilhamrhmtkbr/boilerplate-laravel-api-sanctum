<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectMilestone\Exports\ProjectMilestoneExport;
use App\Infrastructure\Project\ProjectMilestone\Persistence\ProjectMilestoneQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ProjectMilestoneExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ProjectMilestoneQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ProjectMilestoneExport($queries->filtered($request->criteria())),
            'project-milestones.xlsx',
        );
    }
}
