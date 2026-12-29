<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Application\Asset\AssetTransfer\Actions\CreateAssetTransferAction;
use App\Application\Asset\AssetTransfer\Actions\DeleteAssetTransferAction;
use App\Application\Asset\AssetTransfer\Actions\GetAssetTransferAction;
use App\Application\Asset\AssetTransfer\Actions\ListAssetTransferAction;
use App\Application\Asset\AssetTransfer\Actions\UpdateAssetTransferAction;
use App\Application\Asset\AssetTransfer\DTOs\AssetTransferData;
use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;
use App\Presentation\Http\Requests\Asset\AssetTransfer\StoreAssetTransferRequest;
use App\Presentation\Http\Requests\Asset\AssetTransfer\UpdateAssetTransferRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Asset\AssetTransferResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AssetTransferController
{
    public function index(ListRequest $request, ListAssetTransferAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AssetTransferResource::class,
        );
    }

    public function store(StoreAssetTransferRequest $request, CreateAssetTransferAction $action): JsonResponse
    {
        $entity = $action->handle(AssetTransferData::fromArray($request->validated()));

        return ApiResponse::success(new AssetTransferResource($entity), __(':name created.', ['name' => 'Asset Transfer']), 201);
    }

    public function show(AssetTransferModel $record, GetAssetTransferAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AssetTransferResource($entity));
    }

    public function update(AssetTransferModel $record, UpdateAssetTransferRequest $request, UpdateAssetTransferAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AssetTransferData::fromArray($request->validated()));

        return ApiResponse::success(new AssetTransferResource($entity), __(':name updated.', ['name' => 'Asset Transfer']));
    }

    public function destroy(AssetTransferModel $record, DeleteAssetTransferAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Asset Transfer']));
    }
}
