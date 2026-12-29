<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Activity\Exports\ActivityExport;
use App\Infrastructure\CRM\Activity\Persistence\ActivityQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ActivityExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ActivityQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ActivityExport($queries->filtered($request->criteria())),
            'activities.xlsx',
        );
    }
}
