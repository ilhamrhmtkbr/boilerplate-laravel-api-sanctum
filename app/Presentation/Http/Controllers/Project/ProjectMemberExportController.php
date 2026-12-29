<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectMember\Exports\ProjectMemberExport;
use App\Infrastructure\Project\ProjectMember\Persistence\ProjectMemberQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ProjectMemberExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ProjectMemberQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ProjectMemberExport($queries->filtered($request->criteria())),
            'project-members.xlsx',
        );
    }
}
