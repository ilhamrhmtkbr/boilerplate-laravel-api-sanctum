<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetDisposal\Exports\AssetDisposalExport;
use App\Infrastructure\Asset\AssetDisposal\Persistence\AssetDisposalQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AssetDisposalExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AssetDisposalQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AssetDisposalExport($queries->filtered($request->criteria())),
            'asset-disposals.xlsx',
        );
    }
}
