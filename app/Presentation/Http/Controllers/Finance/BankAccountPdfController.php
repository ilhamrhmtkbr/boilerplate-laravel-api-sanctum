<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;
use App\Infrastructure\Finance\BankAccount\Persistence\BankAccountQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Bank Account: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class BankAccountPdfController
{
    public function index(ListRequest $request, BankAccountQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Bank Account List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (BankAccountModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('bank-accounts.pdf');
    }

    public function show(BankAccountModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Bank Account #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('bank-accounts-'.$record->getKey().'.pdf');
    }
}
