<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;
use App\Infrastructure\Accounting\TrialBalance\Persistence\TrialBalanceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Trial Balance: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class TrialBalancePdfController
{
    public function index(ListRequest $request, TrialBalanceQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Trial Balance List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (TrialBalanceModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('trial-balances.pdf');
    }

    public function show(TrialBalanceModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Trial Balance #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('trial-balances-'.$record->getKey().'.pdf');
    }
}
