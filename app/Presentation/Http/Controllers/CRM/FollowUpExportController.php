<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\FollowUp\Exports\FollowUpExport;
use App\Infrastructure\CRM\FollowUp\Persistence\FollowUpQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class FollowUpExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, FollowUpQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new FollowUpExport($queries->filtered($request->criteria())),
            'follow-ups.xlsx',
        );
    }
}
