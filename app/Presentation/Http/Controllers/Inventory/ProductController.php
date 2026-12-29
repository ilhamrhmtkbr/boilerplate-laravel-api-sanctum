<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Application\Inventory\Product\Actions\CreateProductAction;
use App\Application\Inventory\Product\Actions\DeleteProductAction;
use App\Application\Inventory\Product\Actions\GetProductAction;
use App\Application\Inventory\Product\Actions\ListProductAction;
use App\Application\Inventory\Product\Actions\UpdateProductAction;
use App\Application\Inventory\Product\DTOs\ProductData;
use App\Infrastructure\Inventory\Product\Models\ProductModel;
use App\Presentation\Http\Requests\Inventory\Product\StoreProductRequest;
use App\Presentation\Http\Requests\Inventory\Product\UpdateProductRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Inventory\ProductResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ProductController
{
    public function index(ListRequest $request, ListProductAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ProductResource::class,
        );
    }

    public function store(StoreProductRequest $request, CreateProductAction $action): JsonResponse
    {
        $entity = $action->handle(ProductData::fromArray($request->validated()));

        return ApiResponse::success(new ProductResource($entity), __(':name created.', ['name' => 'Product']), 201);
    }

    public function show(ProductModel $record, GetProductAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ProductResource($entity));
    }

    public function update(ProductModel $record, UpdateProductRequest $request, UpdateProductAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ProductData::fromArray($request->validated()));

        return ApiResponse::success(new ProductResource($entity), __(':name updated.', ['name' => 'Product']));
    }

    public function destroy(ProductModel $record, DeleteProductAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Product']));
    }
}
