<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Payment\Models\PaymentModel;
use App\Infrastructure\Finance\Payment\Persistence\PaymentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Payment: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PaymentPdfController
{
    public function index(ListRequest $request, PaymentQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Payment List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PaymentModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('payments.pdf');
    }

    public function show(PaymentModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Payment #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('payments-'.$record->getKey().'.pdf');
    }
}
