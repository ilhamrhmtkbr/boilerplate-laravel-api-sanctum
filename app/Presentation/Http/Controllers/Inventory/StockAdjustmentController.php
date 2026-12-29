<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Application\Inventory\StockAdjustment\Actions\CreateStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\Actions\DeleteStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\Actions\GetStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\Actions\ListStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\Actions\UpdateStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\DTOs\StockAdjustmentData;
use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;
use App\Presentation\Http\Requests\Inventory\StockAdjustment\StoreStockAdjustmentRequest;
use App\Presentation\Http\Requests\Inventory\StockAdjustment\UpdateStockAdjustmentRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Inventory\StockAdjustmentResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class StockAdjustmentController
{
    public function index(ListRequest $request, ListStockAdjustmentAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            StockAdjustmentResource::class,
        );
    }

    public function store(StoreStockAdjustmentRequest $request, CreateStockAdjustmentAction $action): JsonResponse
    {
        $entity = $action->handle(StockAdjustmentData::fromArray($request->validated()));

        return ApiResponse::success(new StockAdjustmentResource($entity), __(':name created.', ['name' => 'Stock Adjustment']), 201);
    }

    public function show(StockAdjustmentModel $record, GetStockAdjustmentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new StockAdjustmentResource($entity));
    }

    public function update(StockAdjustmentModel $record, UpdateStockAdjustmentRequest $request, UpdateStockAdjustmentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), StockAdjustmentData::fromArray($request->validated()));

        return ApiResponse::success(new StockAdjustmentResource($entity), __(':name updated.', ['name' => 'Stock Adjustment']));
    }

    public function destroy(StockAdjustmentModel $record, DeleteStockAdjustmentAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Stock Adjustment']));
    }
}
