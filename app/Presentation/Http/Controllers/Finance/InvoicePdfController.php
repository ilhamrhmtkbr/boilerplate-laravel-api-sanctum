<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;
use App\Infrastructure\Finance\Invoice\Persistence\InvoiceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Invoice: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class InvoicePdfController
{
    public function index(ListRequest $request, InvoiceQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Invoice List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (InvoiceModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('invoices.pdf');
    }

    public function show(InvoiceModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Invoice #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('invoices-'.$record->getKey().'.pdf');
    }
}
