<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Application\Asset\AssetCategory\Actions\CreateAssetCategoryAction;
use App\Application\Asset\AssetCategory\Actions\DeleteAssetCategoryAction;
use App\Application\Asset\AssetCategory\Actions\GetAssetCategoryAction;
use App\Application\Asset\AssetCategory\Actions\ListAssetCategoryAction;
use App\Application\Asset\AssetCategory\Actions\UpdateAssetCategoryAction;
use App\Application\Asset\AssetCategory\DTOs\AssetCategoryData;
use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;
use App\Presentation\Http\Requests\Asset\AssetCategory\StoreAssetCategoryRequest;
use App\Presentation\Http\Requests\Asset\AssetCategory\UpdateAssetCategoryRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Asset\AssetCategoryResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AssetCategoryController
{
    public function index(ListRequest $request, ListAssetCategoryAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AssetCategoryResource::class,
        );
    }

    public function store(StoreAssetCategoryRequest $request, CreateAssetCategoryAction $action): JsonResponse
    {
        $entity = $action->handle(AssetCategoryData::fromArray($request->validated()));

        return ApiResponse::success(new AssetCategoryResource($entity), __(':name created.', ['name' => 'Asset Category']), 201);
    }

    public function show(AssetCategoryModel $record, GetAssetCategoryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AssetCategoryResource($entity));
    }

    public function update(AssetCategoryModel $record, UpdateAssetCategoryRequest $request, UpdateAssetCategoryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AssetCategoryData::fromArray($request->validated()));

        return ApiResponse::success(new AssetCategoryResource($entity), __(':name updated.', ['name' => 'Asset Category']));
    }

    public function destroy(AssetCategoryModel $record, DeleteAssetCategoryAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Asset Category']));
    }
}
