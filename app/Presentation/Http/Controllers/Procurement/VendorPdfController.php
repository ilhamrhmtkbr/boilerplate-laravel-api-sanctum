<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Infrastructure\Procurement\Vendor\Models\VendorModel;
use App\Infrastructure\Procurement\Vendor\Persistence\VendorQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Vendor: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class VendorPdfController
{
    public function index(ListRequest $request, VendorQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Vendor List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (VendorModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('vendors.pdf');
    }

    public function show(VendorModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Vendor #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('vendors-'.$record->getKey().'.pdf');
    }
}
