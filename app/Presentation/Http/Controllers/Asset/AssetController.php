<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Application\Asset\Asset\Actions\CreateAssetAction;
use App\Application\Asset\Asset\Actions\DeleteAssetAction;
use App\Application\Asset\Asset\Actions\GetAssetAction;
use App\Application\Asset\Asset\Actions\ListAssetAction;
use App\Application\Asset\Asset\Actions\UpdateAssetAction;
use App\Application\Asset\Asset\DTOs\AssetData;
use App\Infrastructure\Asset\Asset\Models\AssetModel;
use App\Presentation\Http\Requests\Asset\Asset\StoreAssetRequest;
use App\Presentation\Http\Requests\Asset\Asset\UpdateAssetRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Asset\AssetResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AssetController
{
    public function index(ListRequest $request, ListAssetAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AssetResource::class,
        );
    }

    public function store(StoreAssetRequest $request, CreateAssetAction $action): JsonResponse
    {
        $entity = $action->handle(AssetData::fromArray($request->validated()));

        return ApiResponse::success(new AssetResource($entity), __(':name created.', ['name' => 'Asset']), 201);
    }

    public function show(AssetModel $record, GetAssetAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AssetResource($entity));
    }

    public function update(AssetModel $record, UpdateAssetRequest $request, UpdateAssetAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AssetData::fromArray($request->validated()));

        return ApiResponse::success(new AssetResource($entity), __(':name updated.', ['name' => 'Asset']));
    }

    public function destroy(AssetModel $record, DeleteAssetAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Asset']));
    }
}
