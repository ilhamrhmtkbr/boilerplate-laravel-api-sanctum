<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;
use App\Infrastructure\Inventory\StockOpname\Persistence\StockOpnameQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Stock Opname: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class StockOpnamePdfController
{
    public function index(ListRequest $request, StockOpnameQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Stock Opname List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (StockOpnameModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('stock-opnames.pdf');
    }

    public function show(StockOpnameModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Stock Opname #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('stock-opnames-'.$record->getKey().'.pdf');
    }
}
