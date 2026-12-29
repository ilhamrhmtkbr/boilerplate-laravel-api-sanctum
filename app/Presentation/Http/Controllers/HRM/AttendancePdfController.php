<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;
use App\Infrastructure\HRM\Attendance\Persistence\AttendanceQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Attendance: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class AttendancePdfController
{
    public function index(ListRequest $request, AttendanceQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Attendance List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (AttendanceModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('attendances.pdf');
    }

    public function show(AttendanceModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Attendance #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('attendances-'.$record->getKey().'.pdf');
    }
}
