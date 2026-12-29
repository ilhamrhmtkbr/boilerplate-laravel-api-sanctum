<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\Product\Exports\ProductExport;
use App\Infrastructure\Inventory\Product\Persistence\ProductQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ProductExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ProductQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ProductExport($queries->filtered($request->criteria())),
            'products.xlsx',
        );
    }
}
