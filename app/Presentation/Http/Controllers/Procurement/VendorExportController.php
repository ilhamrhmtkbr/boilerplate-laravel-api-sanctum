<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\Vendor\Exports\VendorExport;
use App\Infrastructure\Procurement\Vendor\Persistence\VendorQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class VendorExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, VendorQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new VendorExport($queries->filtered($request->criteria())),
            'vendors.xlsx',
        );
    }
}
