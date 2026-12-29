<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;
use App\Infrastructure\Project\ProjectMember\Persistence\ProjectMemberQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Project Member: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ProjectMemberPdfController
{
    public function index(ListRequest $request, ProjectMemberQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Project Member List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ProjectMemberModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('project-members.pdf');
    }

    public function show(ProjectMemberModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Project Member #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('project-members-'.$record->getKey().'.pdf');
    }
}
