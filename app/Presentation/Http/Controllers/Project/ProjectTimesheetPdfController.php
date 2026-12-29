<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use App\Infrastructure\Project\ProjectTimesheet\Persistence\ProjectTimesheetQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Project Timesheet: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ProjectTimesheetPdfController
{
    public function index(ListRequest $request, ProjectTimesheetQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Project Timesheet List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ProjectTimesheetModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('project-timesheets.pdf');
    }

    public function show(ProjectTimesheetModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Project Timesheet #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('project-timesheets-'.$record->getKey().'.pdf');
    }
}
