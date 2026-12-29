<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Lead\Exports\LeadExport;
use App\Infrastructure\CRM\Lead\Persistence\LeadQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class LeadExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, LeadQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new LeadExport($queries->filtered($request->criteria())),
            'leads.xlsx',
        );
    }
}
