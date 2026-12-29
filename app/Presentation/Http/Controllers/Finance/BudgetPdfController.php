<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Budget\Models\BudgetModel;
use App\Infrastructure\Finance\Budget\Persistence\BudgetQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Budget: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class BudgetPdfController
{
    public function index(ListRequest $request, BudgetQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Budget List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (BudgetModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('budgets.pdf');
    }

    public function show(BudgetModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Budget #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('budgets-'.$record->getKey().'.pdf');
    }
}
