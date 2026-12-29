<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;
use App\Infrastructure\Finance\CostCenter\Persistence\CostCenterQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Cost Center: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class CostCenterPdfController
{
    public function index(ListRequest $request, CostCenterQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Cost Center List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (CostCenterModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('cost-centers.pdf');
    }

    public function show(CostCenterModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Cost Center #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('cost-centers-'.$record->getKey().'.pdf');
    }
}
