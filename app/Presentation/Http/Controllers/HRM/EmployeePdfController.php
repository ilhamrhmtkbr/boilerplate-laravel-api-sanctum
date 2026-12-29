<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Employee\Models\EmployeeModel;
use App\Infrastructure\HRM\Employee\Persistence\EmployeeQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Employee: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class EmployeePdfController
{
    public function index(ListRequest $request, EmployeeQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Employee List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (EmployeeModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('employees.pdf');
    }

    public function show(EmployeeModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Employee #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('employees-'.$record->getKey().'.pdf');
    }
}
