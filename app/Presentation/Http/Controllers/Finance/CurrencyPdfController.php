<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Currency\Models\CurrencyModel;
use App\Infrastructure\Finance\Currency\Persistence\CurrencyQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Currency: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class CurrencyPdfController
{
    public function index(ListRequest $request, CurrencyQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Currency List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (CurrencyModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('currencies.pdf');
    }

    public function show(CurrencyModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Currency #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('currencies-'.$record->getKey().'.pdf');
    }
}
