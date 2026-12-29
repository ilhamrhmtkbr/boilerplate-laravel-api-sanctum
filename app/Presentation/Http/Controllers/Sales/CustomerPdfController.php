<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Infrastructure\Sales\Customer\Models\CustomerModel;
use App\Infrastructure\Sales\Customer\Persistence\CustomerQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Customer: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class CustomerPdfController
{
    public function index(ListRequest $request, CustomerQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Customer List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (CustomerModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('customers.pdf');
    }

    public function show(CustomerModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Customer #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('customers-'.$record->getKey().'.pdf');
    }
}
