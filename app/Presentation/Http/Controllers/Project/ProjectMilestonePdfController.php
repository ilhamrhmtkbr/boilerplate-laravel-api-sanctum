<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;
use App\Infrastructure\Project\ProjectMilestone\Persistence\ProjectMilestoneQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Project Milestone: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ProjectMilestonePdfController
{
    public function index(ListRequest $request, ProjectMilestoneQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Project Milestone List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ProjectMilestoneModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('project-milestones.pdf');
    }

    public function show(ProjectMilestoneModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Project Milestone #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('project-milestones-'.$record->getKey().'.pdf');
    }
}
