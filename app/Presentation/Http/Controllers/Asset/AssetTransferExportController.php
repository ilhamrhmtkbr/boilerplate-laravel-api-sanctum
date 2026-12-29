<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetTransfer\Exports\AssetTransferExport;
use App\Infrastructure\Asset\AssetTransfer\Persistence\AssetTransferQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AssetTransferExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AssetTransferQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AssetTransferExport($queries->filtered($request->criteria())),
            'asset-transfers.xlsx',
        );
    }
}
