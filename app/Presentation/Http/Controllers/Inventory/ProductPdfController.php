<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\Product\Models\ProductModel;
use App\Infrastructure\Inventory\Product\Persistence\ProductQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Product: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ProductPdfController
{
    public function index(ListRequest $request, ProductQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Product List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ProductModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('products.pdf');
    }

    public function show(ProductModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Product #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('products-'.$record->getKey().'.pdf');
    }
}
