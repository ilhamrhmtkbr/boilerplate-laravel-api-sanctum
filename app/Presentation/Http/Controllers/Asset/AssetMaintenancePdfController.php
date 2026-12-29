<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;
use App\Infrastructure\Asset\AssetMaintenance\Persistence\AssetMaintenanceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Asset Maintenance: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class AssetMaintenancePdfController
{
    public function index(ListRequest $request, AssetMaintenanceQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Asset Maintenance List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (AssetMaintenanceModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('asset-maintenances.pdf');
    }

    public function show(AssetMaintenanceModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Asset Maintenance #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('asset-maintenances-'.$record->getKey().'.pdf');
    }
}
