<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Infrastructure\Finance\Payment\Exports\PaymentExport;
use App\Infrastructure\Finance\Payment\Persistence\PaymentQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PaymentExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, PaymentQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new PaymentExport($queries->filtered($request->criteria())),
            'payments.xlsx',
        );
    }
}
