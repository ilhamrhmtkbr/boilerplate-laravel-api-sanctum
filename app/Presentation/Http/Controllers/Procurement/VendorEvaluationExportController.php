<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\VendorEvaluation\Exports\VendorEvaluationExport;
use App\Infrastructure\Procurement\VendorEvaluation\Persistence\VendorEvaluationQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class VendorEvaluationExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, VendorEvaluationQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new VendorEvaluationExport($queries->filtered($request->criteria())),
            'vendor-evaluations.xlsx',
        );
    }
}
