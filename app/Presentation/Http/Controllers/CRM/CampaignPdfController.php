<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Campaign\Models\CampaignModel;
use App\Infrastructure\CRM\Campaign\Persistence\CampaignQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Campaign: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class CampaignPdfController
{
    public function index(ListRequest $request, CampaignQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Campaign List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (CampaignModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('campaigns.pdf');
    }

    public function show(CampaignModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Campaign #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('campaigns-'.$record->getKey().'.pdf');
    }
}
