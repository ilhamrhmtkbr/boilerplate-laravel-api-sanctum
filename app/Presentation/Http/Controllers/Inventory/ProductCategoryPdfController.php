<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;
use App\Infrastructure\Inventory\ProductCategory\Persistence\ProductCategoryQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Product Category: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ProductCategoryPdfController
{
    public function index(ListRequest $request, ProductCategoryQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Product Category List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ProductCategoryModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('product-categories.pdf');
    }

    public function show(ProductCategoryModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Product Category #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('product-categories-'.$record->getKey().'.pdf');
    }
}
