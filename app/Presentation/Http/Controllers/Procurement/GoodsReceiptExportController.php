<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\GoodsReceipt\Exports\GoodsReceiptExport;
use App\Infrastructure\Procurement\GoodsReceipt\Persistence\GoodsReceiptQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class GoodsReceiptExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, GoodsReceiptQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new GoodsReceiptExport($queries->filtered($request->criteria())),
            'goods-receipts.xlsx',
        );
    }
}
