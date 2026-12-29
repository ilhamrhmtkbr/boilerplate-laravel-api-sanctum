<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Application\Inventory\Warehouse\Actions\CreateWarehouseAction;
use App\Application\Inventory\Warehouse\Actions\DeleteWarehouseAction;
use App\Application\Inventory\Warehouse\Actions\GetWarehouseAction;
use App\Application\Inventory\Warehouse\Actions\ListWarehouseAction;
use App\Application\Inventory\Warehouse\Actions\UpdateWarehouseAction;
use App\Application\Inventory\Warehouse\DTOs\WarehouseData;
use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;
use App\Presentation\Http\Requests\Inventory\Warehouse\StoreWarehouseRequest;
use App\Presentation\Http\Requests\Inventory\Warehouse\UpdateWarehouseRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Inventory\WarehouseResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class WarehouseController
{
    public function index(ListRequest $request, ListWarehouseAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            WarehouseResource::class,
        );
    }

    public function store(StoreWarehouseRequest $request, CreateWarehouseAction $action): JsonResponse
    {
        $entity = $action->handle(WarehouseData::fromArray($request->validated()));

        return ApiResponse::success(new WarehouseResource($entity), __(':name created.', ['name' => 'Warehouse']), 201);
    }

    public function show(WarehouseModel $record, GetWarehouseAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new WarehouseResource($entity));
    }

    public function update(WarehouseModel $record, UpdateWarehouseRequest $request, UpdateWarehouseAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), WarehouseData::fromArray($request->validated()));

        return ApiResponse::success(new WarehouseResource($entity), __(':name updated.', ['name' => 'Warehouse']));
    }

    public function destroy(WarehouseModel $record, DeleteWarehouseAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Warehouse']));
    }
}
