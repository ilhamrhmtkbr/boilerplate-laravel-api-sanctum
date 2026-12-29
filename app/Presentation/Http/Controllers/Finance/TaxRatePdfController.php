<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;
use App\Infrastructure\Finance\TaxRate\Persistence\TaxRateQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Tax Rate: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class TaxRatePdfController
{
    public function index(ListRequest $request, TaxRateQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Tax Rate List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (TaxRateModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('tax-rates.pdf');
    }

    public function show(TaxRateModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Tax Rate #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('tax-rates-'.$record->getKey().'.pdf');
    }
}
