<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\ProductCategory\Exports\ProductCategoryExport;
use App\Infrastructure\Inventory\ProductCategory\Persistence\ProductCategoryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ProductCategoryExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ProductCategoryQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ProductCategoryExport($queries->filtered($request->criteria())),
            'product-categories.xlsx',
        );
    }
}
