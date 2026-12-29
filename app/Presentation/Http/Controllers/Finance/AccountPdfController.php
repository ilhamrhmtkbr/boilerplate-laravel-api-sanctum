<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Account\Models\AccountModel;
use App\Infrastructure\Finance\Account\Persistence\AccountQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Account: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class AccountPdfController
{
    public function index(ListRequest $request, AccountQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Account List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (AccountModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('accounts.pdf');
    }

    public function show(AccountModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Account #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('accounts-'.$record->getKey().'.pdf');
    }
}
