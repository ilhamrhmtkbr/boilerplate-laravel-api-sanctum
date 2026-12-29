<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;
use App\Infrastructure\Procurement\PurchaseRequest\Persistence\PurchaseRequestQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Purchase Request: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PurchaseRequestPdfController
{
    public function index(ListRequest $request, PurchaseRequestQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Purchase Request List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PurchaseRequestModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('purchase-requests.pdf');
    }

    public function show(PurchaseRequestModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Purchase Request #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('purchase-requests-'.$record->getKey().'.pdf');
    }
}
