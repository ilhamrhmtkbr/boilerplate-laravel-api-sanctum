<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetCategory\Exports\AssetCategoryExport;
use App\Infrastructure\Asset\AssetCategory\Persistence\AssetCategoryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AssetCategoryExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AssetCategoryQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AssetCategoryExport($queries->filtered($request->criteria())),
            'asset-categories.xlsx',
        );
    }
}
