<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Contract\Exports\ContractExport;
use App\Infrastructure\HRM\Contract\Persistence\ContractQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ContractExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ContractQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ContractExport($queries->filtered($request->criteria())),
            'contracts.xlsx',
        );
    }
}
