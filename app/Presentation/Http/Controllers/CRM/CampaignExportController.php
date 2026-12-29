<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Campaign\Exports\CampaignExport;
use App\Infrastructure\CRM\Campaign\Persistence\CampaignQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class CampaignExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, CampaignQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new CampaignExport($queries->filtered($request->criteria())),
            'campaigns.xlsx',
        );
    }
}
