<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Leave\Models\LeaveModel;
use App\Infrastructure\HRM\Leave\Persistence\LeaveQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Leave: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class LeavePdfController
{
    public function index(ListRequest $request, LeaveQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Leave List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (LeaveModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('leaves.pdf');
    }

    public function show(LeaveModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Leave #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('leaves-'.$record->getKey().'.pdf');
    }
}
