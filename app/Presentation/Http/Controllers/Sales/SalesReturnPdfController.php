<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;
use App\Infrastructure\Sales\SalesReturn\Persistence\SalesReturnQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Sales Return: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class SalesReturnPdfController
{
    public function index(ListRequest $request, SalesReturnQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Sales Return List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (SalesReturnModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('sales-returns.pdf');
    }

    public function show(SalesReturnModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Sales Return #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('sales-returns-'.$record->getKey().'.pdf');
    }
}
