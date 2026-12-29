<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Position\Models\PositionModel;
use App\Infrastructure\HRM\Position\Persistence\PositionQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Position: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PositionPdfController
{
    public function index(ListRequest $request, PositionQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Position List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PositionModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('positions.pdf');
    }

    public function show(PositionModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Position #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('positions-'.$record->getKey().'.pdf');
    }
}
