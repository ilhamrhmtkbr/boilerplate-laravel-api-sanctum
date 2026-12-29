<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\Quotation\Models\QuotationModel;
use App\Infrastructure\Sales\Quotation\Persistence\QuotationQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Quotation: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class QuotationPdfController
{
    public function index(ListRequest $request, QuotationQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Quotation List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (QuotationModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('quotations.pdf');
    }

    public function show(QuotationModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Quotation #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('quotations-'.$record->getKey().'.pdf');
    }
}
