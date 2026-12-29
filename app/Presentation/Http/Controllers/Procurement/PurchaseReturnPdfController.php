<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;
use App\Infrastructure\Procurement\PurchaseReturn\Persistence\PurchaseReturnQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Purchase Return: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PurchaseReturnPdfController
{
    public function index(ListRequest $request, PurchaseReturnQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Purchase Return List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PurchaseReturnModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('purchase-returns.pdf');
    }

    public function show(PurchaseReturnModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Purchase Return #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('purchase-returns-'.$record->getKey().'.pdf');
    }
}
