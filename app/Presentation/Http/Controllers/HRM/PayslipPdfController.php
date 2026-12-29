<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Payslip\Models\PayslipModel;
use App\Infrastructure\HRM\Payslip\Persistence\PayslipQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Payslip: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class PayslipPdfController
{
    public function index(ListRequest $request, PayslipQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Payslip List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (PayslipModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('payslips.pdf');
    }

    public function show(PayslipModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Payslip #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('payslips-'.$record->getKey().'.pdf');
    }
}
