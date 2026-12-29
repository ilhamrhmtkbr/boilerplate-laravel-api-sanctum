<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;
use App\Infrastructure\Inventory\StockAdjustment\Persistence\StockAdjustmentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Stock Adjustment: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class StockAdjustmentPdfController
{
    public function index(ListRequest $request, StockAdjustmentQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Stock Adjustment List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (StockAdjustmentModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('stock-adjustments.pdf');
    }

    public function show(StockAdjustmentModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Stock Adjustment #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('stock-adjustments-'.$record->getKey().'.pdf');
    }
}
