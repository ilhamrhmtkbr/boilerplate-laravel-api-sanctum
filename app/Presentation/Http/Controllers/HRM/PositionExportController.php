<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Infrastructure\HRM\Position\Exports\PositionExport;
use App\Infrastructure\HRM\Position\Persistence\PositionQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PositionExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PositionQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PositionExport($queries->filtered($request->criteria())),
            'positions.xlsx',
        );
    }
}
