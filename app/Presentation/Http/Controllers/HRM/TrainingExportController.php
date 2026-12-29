<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Training\Exports\TrainingExport;
use App\Infrastructure\HRM\Training\Persistence\TrainingQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class TrainingExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, TrainingQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new TrainingExport($queries->filtered($request->criteria())),
            'trainings.xlsx',
        );
    }
}
