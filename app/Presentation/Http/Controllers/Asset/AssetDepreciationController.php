<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Application\Asset\AssetDepreciation\Actions\CreateAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\Actions\DeleteAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\Actions\GetAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\Actions\ListAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\Actions\UpdateAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\DTOs\AssetDepreciationData;
use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;
use App\Presentation\Http\Requests\Asset\AssetDepreciation\StoreAssetDepreciationRequest;
use App\Presentation\Http\Requests\Asset\AssetDepreciation\UpdateAssetDepreciationRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Asset\AssetDepreciationResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AssetDepreciationController
{
    public function index(ListRequest $request, ListAssetDepreciationAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AssetDepreciationResource::class,
        );
    }

    public function store(StoreAssetDepreciationRequest $request, CreateAssetDepreciationAction $action): JsonResponse
    {
        $entity = $action->handle(AssetDepreciationData::fromArray($request->validated()));

        return ApiResponse::success(new AssetDepreciationResource($entity), __(':name created.', ['name' => 'Asset Depreciation']), 201);
    }

    public function show(AssetDepreciationModel $record, GetAssetDepreciationAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AssetDepreciationResource($entity));
    }

    public function update(AssetDepreciationModel $record, UpdateAssetDepreciationRequest $request, UpdateAssetDepreciationAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AssetDepreciationData::fromArray($request->validated()));

        return ApiResponse::success(new AssetDepreciationResource($entity), __(':name updated.', ['name' => 'Asset Depreciation']));
    }

    public function destroy(AssetDepreciationModel $record, DeleteAssetDepreciationAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Asset Depreciation']));
    }
}
