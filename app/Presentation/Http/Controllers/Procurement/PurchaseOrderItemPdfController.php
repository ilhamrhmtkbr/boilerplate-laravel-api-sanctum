<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;
use App\Infrastructure\Procurement\PurchaseOrderItem\Persistence\PurchaseOrderItemQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Purchase Order Item: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PurchaseOrderItemPdfController
{
    public function index(ListRequest $request, PurchaseOrderItemQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Purchase Order Item List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PurchaseOrderItemModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('purchase-order-items.pdf');
    }

    public function show(PurchaseOrderItemModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Purchase Order Item #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('purchase-order-items-'.$record->getKey().'.pdf');
    }
}
