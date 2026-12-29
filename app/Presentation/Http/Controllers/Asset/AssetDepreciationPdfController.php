<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;
use App\Infrastructure\Asset\AssetDepreciation\Persistence\AssetDepreciationQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Asset Depreciation: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class AssetDepreciationPdfController
{
    public function index(ListRequest $request, AssetDepreciationQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Asset Depreciation List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (AssetDepreciationModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('asset-depreciations.pdf');
    }

    public function show(AssetDepreciationModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Asset Depreciation #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('asset-depreciations-'.$record->getKey().'.pdf');
    }
}
