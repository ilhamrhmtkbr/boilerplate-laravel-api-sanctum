<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;
use App\Infrastructure\CRM\Opportunity\Persistence\OpportunityQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Opportunity: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class OpportunityPdfController
{
    public function index(ListRequest $request, OpportunityQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Opportunity List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (OpportunityModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('opportunities.pdf');
    }

    public function show(OpportunityModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Opportunity #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('opportunities-'.$record->getKey().'.pdf');
    }
}
