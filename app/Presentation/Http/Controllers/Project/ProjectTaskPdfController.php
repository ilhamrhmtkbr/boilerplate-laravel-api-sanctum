<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;
use App\Infrastructure\Project\ProjectTask\Persistence\ProjectTaskQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Project Task: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ProjectTaskPdfController
{
    public function index(ListRequest $request, ProjectTaskQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Project Task List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ProjectTaskModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('project-tasks.pdf');
    }

    public function show(ProjectTaskModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Project Task #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('project-tasks-'.$record->getKey().'.pdf');
    }
}
