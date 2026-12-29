<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetDepreciation\Exports\AssetDepreciationExport;
use App\Infrastructure\Asset\AssetDepreciation\Persistence\AssetDepreciationQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AssetDepreciationExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AssetDepreciationQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AssetDepreciationExport($queries->filtered($request->criteria())),
            'asset-depreciations.xlsx',
        );
    }
}
