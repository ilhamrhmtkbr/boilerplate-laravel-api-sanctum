<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Application\Inventory\StockMovement\Actions\CreateStockMovementAction;
use App\Application\Inventory\StockMovement\Actions\DeleteStockMovementAction;
use App\Application\Inventory\StockMovement\Actions\GetStockMovementAction;
use App\Application\Inventory\StockMovement\Actions\ListStockMovementAction;
use App\Application\Inventory\StockMovement\Actions\UpdateStockMovementAction;
use App\Application\Inventory\StockMovement\DTOs\StockMovementData;
use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;
use App\Presentation\Http\Requests\Inventory\StockMovement\StoreStockMovementRequest;
use App\Presentation\Http\Requests\Inventory\StockMovement\UpdateStockMovementRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Inventory\StockMovementResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class StockMovementController
{
    public function index(ListRequest $request, ListStockMovementAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            StockMovementResource::class,
        );
    }

    public function store(StoreStockMovementRequest $request, CreateStockMovementAction $action): JsonResponse
    {
        $entity = $action->handle(StockMovementData::fromArray($request->validated()));

        return ApiResponse::success(new StockMovementResource($entity), __(':name created.', ['name' => 'Stock Movement']), 201);
    }

    public function show(StockMovementModel $record, GetStockMovementAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new StockMovementResource($entity));
    }

    public function update(StockMovementModel $record, UpdateStockMovementRequest $request, UpdateStockMovementAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), StockMovementData::fromArray($request->validated()));

        return ApiResponse::success(new StockMovementResource($entity), __(':name updated.', ['name' => 'Stock Movement']));
    }

    public function destroy(StockMovementModel $record, DeleteStockMovementAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Stock Movement']));
    }
}
