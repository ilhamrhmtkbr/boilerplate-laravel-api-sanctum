<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\PriceList\Models\PriceListModel;
use App\Infrastructure\Sales\PriceList\Persistence\PriceListQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Price List: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PriceListPdfController
{
    public function index(ListRequest $request, PriceListQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Price List List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PriceListModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('price-lists.pdf');
    }

    public function show(PriceListModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Price List #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('price-lists-'.$record->getKey().'.pdf');
    }
}
