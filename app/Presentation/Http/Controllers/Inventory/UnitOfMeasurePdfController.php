<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;
use App\Infrastructure\Inventory\UnitOfMeasure\Persistence\UnitOfMeasureQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Unit Of Measure: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class UnitOfMeasurePdfController
{
    public function index(ListRequest $request, UnitOfMeasureQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Unit Of Measure List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (UnitOfMeasureModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('unit-of-measures.pdf');
    }

    public function show(UnitOfMeasureModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Unit Of Measure #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('unit-of-measures-'.$record->getKey().'.pdf');
    }
}
