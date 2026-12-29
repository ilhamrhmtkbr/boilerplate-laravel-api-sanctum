<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\Project\Models\ProjectModel;
use App\Infrastructure\Project\Project\Persistence\ProjectQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Project: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ProjectPdfController
{
    public function index(ListRequest $request, ProjectQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Project List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ProjectModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('projects.pdf');
    }

    public function show(ProjectModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Project #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('projects-'.$record->getKey().'.pdf');
    }
}
