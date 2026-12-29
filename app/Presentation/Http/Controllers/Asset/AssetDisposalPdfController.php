<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;
use App\Infrastructure\Asset\AssetDisposal\Persistence\AssetDisposalQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Asset Disposal: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class AssetDisposalPdfController
{
    public function index(ListRequest $request, AssetDisposalQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Asset Disposal List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (AssetDisposalModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('asset-disposals.pdf');
    }

    public function show(AssetDisposalModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Asset Disposal #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('asset-disposals-'.$record->getKey().'.pdf');
    }
}
