<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;
use App\Infrastructure\Accounting\GeneralLedger\Persistence\GeneralLedgerQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF General Ledger: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class GeneralLedgerPdfController
{
    public function index(ListRequest $request, GeneralLedgerQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'General Ledger List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (GeneralLedgerModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('general-ledgers.pdf');
    }

    public function show(GeneralLedgerModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'General Ledger #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('general-ledgers-'.$record->getKey().'.pdf');
    }
}
