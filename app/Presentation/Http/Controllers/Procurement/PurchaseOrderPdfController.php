<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;
use App\Infrastructure\Procurement\PurchaseOrder\Persistence\PurchaseOrderQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Purchase Order: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PurchaseOrderPdfController
{
    public function index(ListRequest $request, PurchaseOrderQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Purchase Order List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PurchaseOrderModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('purchase-orders.pdf');
    }

    public function show(PurchaseOrderModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Purchase Order #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('purchase-orders-'.$record->getKey().'.pdf');
    }
}
