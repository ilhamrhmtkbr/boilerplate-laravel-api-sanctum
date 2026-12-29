<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;
use App\Infrastructure\Asset\AssetTransfer\Persistence\AssetTransferQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Asset Transfer: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class AssetTransferPdfController
{
    public function index(ListRequest $request, AssetTransferQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Asset Transfer List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (AssetTransferModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('asset-transfers.pdf');
    }

    public function show(AssetTransferModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Asset Transfer #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('asset-transfers-'.$record->getKey().'.pdf');
    }
}
