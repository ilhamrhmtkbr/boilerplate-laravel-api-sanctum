<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;
use App\Infrastructure\Inventory\Warehouse\Persistence\WarehouseQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Warehouse: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class WarehousePdfController
{
    public function index(ListRequest $request, WarehouseQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Warehouse List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (WarehouseModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('warehouses.pdf');
    }

    public function show(WarehouseModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Warehouse #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('warehouses-'.$record->getKey().'.pdf');
    }
}
