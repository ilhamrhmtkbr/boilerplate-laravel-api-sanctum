<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Lead\Models\LeadModel;
use App\Infrastructure\CRM\Lead\Persistence\LeadQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Lead: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class LeadPdfController
{
    public function index(ListRequest $request, LeadQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Lead List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (LeadModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('leads.pdf');
    }

    public function show(LeadModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Lead #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('leads-'.$record->getKey().'.pdf');
    }
}
