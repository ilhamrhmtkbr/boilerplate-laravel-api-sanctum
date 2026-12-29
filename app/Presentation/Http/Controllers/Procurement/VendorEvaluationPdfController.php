<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;
use App\Infrastructure\Procurement\VendorEvaluation\Persistence\VendorEvaluationQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Vendor Evaluation: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class VendorEvaluationPdfController
{
    public function index(ListRequest $request, VendorEvaluationQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Vendor Evaluation List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (VendorEvaluationModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('vendor-evaluations.pdf');
    }

    public function show(VendorEvaluationModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Vendor Evaluation #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('vendor-evaluations-'.$record->getKey().'.pdf');
    }
}
