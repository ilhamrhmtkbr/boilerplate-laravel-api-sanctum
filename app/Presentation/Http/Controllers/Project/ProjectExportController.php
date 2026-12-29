<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\Project\Exports\ProjectExport;
use App\Infrastructure\Project\Project\Persistence\ProjectQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ProjectExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ProjectQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ProjectExport($queries->filtered($request->criteria())),
            'projects.xlsx',
        );
    }
}
