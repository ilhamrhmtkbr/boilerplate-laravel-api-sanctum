<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;
use App\Infrastructure\Finance\FiscalYear\Persistence\FiscalYearQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Fiscal Year: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class FiscalYearPdfController
{
    public function index(ListRequest $request, FiscalYearQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Fiscal Year List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (FiscalYearModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('fiscal-years.pdf');
    }

    public function show(FiscalYearModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Fiscal Year #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('fiscal-years-'.$record->getKey().'.pdf');
    }
}
