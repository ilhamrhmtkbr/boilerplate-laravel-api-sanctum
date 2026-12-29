<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;
use App\Infrastructure\Sales\SalesOrder\Persistence\SalesOrderQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Sales Order: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class SalesOrderPdfController
{
    public function index(ListRequest $request, SalesOrderQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Sales Order List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (SalesOrderModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('sales-orders.pdf');
    }

    public function show(SalesOrderModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Sales Order #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('sales-orders-'.$record->getKey().'.pdf');
    }
}
