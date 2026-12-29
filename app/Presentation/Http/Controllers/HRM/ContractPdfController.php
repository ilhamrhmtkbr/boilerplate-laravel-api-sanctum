<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Contract\Models\ContractModel;
use App\Infrastructure\HRM\Contract\Persistence\ContractQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Contract: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ContractPdfController
{
    public function index(ListRequest $request, ContractQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Contract List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ContractModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('contracts.pdf');
    }

    public function show(ContractModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Contract #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('contracts-'.$record->getKey().'.pdf');
    }
}
