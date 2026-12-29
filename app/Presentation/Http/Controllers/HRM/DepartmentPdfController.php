<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Department\Models\DepartmentModel;
use App\Infrastructure\HRM\Department\Persistence\DepartmentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Department: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class DepartmentPdfController
{
    public function index(ListRequest $request, DepartmentQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Department List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (DepartmentModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('departments.pdf');
    }

    public function show(DepartmentModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Department #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('departments-'.$record->getKey().'.pdf');
    }
}
