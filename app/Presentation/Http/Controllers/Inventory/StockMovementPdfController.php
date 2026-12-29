<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;
use App\Infrastructure\Inventory\StockMovement\Persistence\StockMovementQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Stock Movement: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class StockMovementPdfController
{
    public function index(ListRequest $request, StockMovementQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Stock Movement List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (StockMovementModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('stock-movements.pdf');
    }

    public function show(StockMovementModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Stock Movement #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('stock-movements-'.$record->getKey().'.pdf');
    }
}
