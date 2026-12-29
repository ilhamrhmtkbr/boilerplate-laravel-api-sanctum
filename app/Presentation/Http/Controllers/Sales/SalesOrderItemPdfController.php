<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;
use App\Infrastructure\Sales\SalesOrderItem\Persistence\SalesOrderItemQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Sales Order Item: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class SalesOrderItemPdfController
{
    public function index(ListRequest $request, SalesOrderItemQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Sales Order Item List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (SalesOrderItemModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('sales-order-items.pdf');
    }

    public function show(SalesOrderItemModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Sales Order Item #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('sales-order-items-'.$record->getKey().'.pdf');
    }
}
