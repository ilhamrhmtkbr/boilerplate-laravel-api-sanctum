<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Application\Inventory\ProductCategory\Actions\CreateProductCategoryAction;
use App\Application\Inventory\ProductCategory\Actions\DeleteProductCategoryAction;
use App\Application\Inventory\ProductCategory\Actions\GetProductCategoryAction;
use App\Application\Inventory\ProductCategory\Actions\ListProductCategoryAction;
use App\Application\Inventory\ProductCategory\Actions\UpdateProductCategoryAction;
use App\Application\Inventory\ProductCategory\DTOs\ProductCategoryData;
use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;
use App\Presentation\Http\Requests\Inventory\ProductCategory\StoreProductCategoryRequest;
use App\Presentation\Http\Requests\Inventory\ProductCategory\UpdateProductCategoryRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Inventory\ProductCategoryResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ProductCategoryController
{
    public function index(ListRequest $request, ListProductCategoryAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ProductCategoryResource::class,
        );
    }

    public function store(StoreProductCategoryRequest $request, CreateProductCategoryAction $action): JsonResponse
    {
        $entity = $action->handle(ProductCategoryData::fromArray($request->validated()));

        return ApiResponse::success(new ProductCategoryResource($entity), __(':name created.', ['name' => 'Product Category']), 201);
    }

    public function show(ProductCategoryModel $record, GetProductCategoryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ProductCategoryResource($entity));
    }

    public function update(ProductCategoryModel $record, UpdateProductCategoryRequest $request, UpdateProductCategoryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ProductCategoryData::fromArray($request->validated()));

        return ApiResponse::success(new ProductCategoryResource($entity), __(':name updated.', ['name' => 'Product Category']));
    }

    public function destroy(ProductCategoryModel $record, DeleteProductCategoryAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Product Category']));
    }
}
