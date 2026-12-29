<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;
use App\Infrastructure\Finance\ExpenseClaim\Persistence\ExpenseClaimQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Expense Claim: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ExpenseClaimPdfController
{
    public function index(ListRequest $request, ExpenseClaimQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Expense Claim List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ExpenseClaimModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('expense-claims.pdf');
    }

    public function show(ExpenseClaimModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Expense Claim #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('expense-claims-'.$record->getKey().'.pdf');
    }
}
