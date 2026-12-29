<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Opportunity\Exports\OpportunityExport;
use App\Infrastructure\CRM\Opportunity\Persistence\OpportunityQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class OpportunityExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, OpportunityQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new OpportunityExport($queries->filtered($request->criteria())),
            'opportunities.xlsx',
        );
    }
}
