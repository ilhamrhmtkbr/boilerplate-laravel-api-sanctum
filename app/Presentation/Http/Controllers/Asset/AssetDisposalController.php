<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Asset;

use App\Application\Asset\AssetDisposal\Actions\CreateAssetDisposalAction;
use App\Application\Asset\AssetDisposal\Actions\DeleteAssetDisposalAction;
use App\Application\Asset\AssetDisposal\Actions\GetAssetDisposalAction;
use App\Application\Asset\AssetDisposal\Actions\ListAssetDisposalAction;
use App\Application\Asset\AssetDisposal\Actions\UpdateAssetDisposalAction;
use App\Application\Asset\AssetDisposal\DTOs\AssetDisposalData;
use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;
use App\Presentation\Http\Requests\Asset\AssetDisposal\StoreAssetDisposalRequest;
use App\Presentation\Http\Requests\Asset\AssetDisposal\UpdateAssetDisposalRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Asset\AssetDisposalResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AssetDisposalController
{
    public function index(ListRequest $request, ListAssetDisposalAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AssetDisposalResource::class,
        );
    }

    public function store(StoreAssetDisposalRequest $request, CreateAssetDisposalAction $action): JsonResponse
    {
        $entity = $action->handle(AssetDisposalData::fromArray($request->validated()));

        return ApiResponse::success(new AssetDisposalResource($entity), __(':name created.', ['name' => 'Asset Disposal']), 201);
    }

    public function show(AssetDisposalModel $record, GetAssetDisposalAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AssetDisposalResource($entity));
    }

    public function update(AssetDisposalModel $record, UpdateAssetDisposalRequest $request, UpdateAssetDisposalAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AssetDisposalData::fromArray($request->validated()));

        return ApiResponse::success(new AssetDisposalResource($entity), __(':name updated.', ['name' => 'Asset Disposal']));
    }

    public function destroy(AssetDisposalModel $record, DeleteAssetDisposalAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Asset Disposal']));
    }
}
