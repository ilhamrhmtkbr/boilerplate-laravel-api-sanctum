<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;
use App\Infrastructure\Sales\DeliveryOrder\Persistence\DeliveryOrderQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Delivery Order: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class DeliveryOrderPdfController
{
    public function index(ListRequest $request, DeliveryOrderQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Delivery Order List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (DeliveryOrderModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('delivery-orders.pdf');
    }

    public function show(DeliveryOrderModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Delivery Order #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('delivery-orders-'.$record->getKey().'.pdf');
    }
}
