<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;
use App\Infrastructure\Asset\AssetCategory\Persistence\AssetCategoryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Asset Category: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class AssetCategoryPdfController
{
    public function index(ListRequest $request, AssetCategoryQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Asset Category List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (AssetCategoryModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('asset-categories.pdf');
    }

    public function show(AssetCategoryModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Asset Category #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('asset-categories-'.$record->getKey().'.pdf');
    }
}
