<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\Asset\Exports\AssetExport;
use App\Infrastructure\Asset\Asset\Persistence\AssetQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AssetExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AssetQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AssetExport($queries->filtered($request->criteria())),
            'assets.xlsx',
        );
    }
}
