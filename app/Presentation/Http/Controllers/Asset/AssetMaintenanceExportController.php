<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetMaintenance\Exports\AssetMaintenanceExport;
use App\Infrastructure\Asset\AssetMaintenance\Persistence\AssetMaintenanceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AssetMaintenanceExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, AssetMaintenanceQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new AssetMaintenanceExport($queries->filtered($request->criteria())),
            'asset-maintenances.xlsx',
        );
    }
}
