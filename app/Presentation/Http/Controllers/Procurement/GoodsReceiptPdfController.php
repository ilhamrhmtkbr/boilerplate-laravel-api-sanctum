<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;
use App\Infrastructure\Procurement\GoodsReceipt\Persistence\GoodsReceiptQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Goods Receipt: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class GoodsReceiptPdfController
{
    public function index(ListRequest $request, GoodsReceiptQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Goods Receipt List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (GoodsReceiptModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('goods-receipts.pdf');
    }

    public function show(GoodsReceiptModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Goods Receipt #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('goods-receipts-'.$record->getKey().'.pdf');
    }
}
