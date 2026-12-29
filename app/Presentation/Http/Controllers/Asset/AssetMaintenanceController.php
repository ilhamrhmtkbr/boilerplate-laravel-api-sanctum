<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Application\Asset\AssetMaintenance\Actions\CreateAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\Actions\DeleteAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\Actions\GetAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\Actions\ListAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\Actions\UpdateAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\DTOs\AssetMaintenanceData;
use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;
use App\Presentation\Http\Requests\Asset\AssetMaintenance\StoreAssetMaintenanceRequest;
use App\Presentation\Http\Requests\Asset\AssetMaintenance\UpdateAssetMaintenanceRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Asset\AssetMaintenanceResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AssetMaintenanceController
{
    public function index(ListRequest $request, ListAssetMaintenanceAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AssetMaintenanceResource::class,
        );
    }

    public function store(StoreAssetMaintenanceRequest $request, CreateAssetMaintenanceAction $action): JsonResponse
    {
        $entity = $action->handle(AssetMaintenanceData::fromArray($request->validated()));

        return ApiResponse::success(new AssetMaintenanceResource($entity), __(':name created.', ['name' => 'Asset Maintenance']), 201);
    }

    public function show(AssetMaintenanceModel $record, GetAssetMaintenanceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AssetMaintenanceResource($entity));
    }

    public function update(AssetMaintenanceModel $record, UpdateAssetMaintenanceRequest $request, UpdateAssetMaintenanceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AssetMaintenanceData::fromArray($request->validated()));

        return ApiResponse::success(new AssetMaintenanceResource($entity), __(':name updated.', ['name' => 'Asset Maintenance']));
    }

    public function destroy(AssetMaintenanceModel $record, DeleteAssetMaintenanceAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Asset Maintenance']));
    }
}
