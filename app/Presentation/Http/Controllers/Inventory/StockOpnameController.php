<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Application\Inventory\StockOpname\Actions\CreateStockOpnameAction;
use App\Application\Inventory\StockOpname\Actions\DeleteStockOpnameAction;
use App\Application\Inventory\StockOpname\Actions\GetStockOpnameAction;
use App\Application\Inventory\StockOpname\Actions\ListStockOpnameAction;
use App\Application\Inventory\StockOpname\Actions\UpdateStockOpnameAction;
use App\Application\Inventory\StockOpname\DTOs\StockOpnameData;
use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;
use App\Presentation\Http\Requests\Inventory\StockOpname\StoreStockOpnameRequest;
use App\Presentation\Http\Requests\Inventory\StockOpname\UpdateStockOpnameRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Inventory\StockOpnameResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class StockOpnameController
{
    public function index(ListRequest $request, ListStockOpnameAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            StockOpnameResource::class,
        );
    }

    public function store(StoreStockOpnameRequest $request, CreateStockOpnameAction $action): JsonResponse
    {
        $entity = $action->handle(StockOpnameData::fromArray($request->validated()));

        return ApiResponse::success(new StockOpnameResource($entity), __(':name created.', ['name' => 'Stock Opname']), 201);
    }

    public function show(StockOpnameModel $record, GetStockOpnameAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new StockOpnameResource($entity));
    }

    public function update(StockOpnameModel $record, UpdateStockOpnameRequest $request, UpdateStockOpnameAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), StockOpnameData::fromArray($request->validated()));

        return ApiResponse::success(new StockOpnameResource($entity), __(':name updated.', ['name' => 'Stock Opname']));
    }

    public function destroy(StockOpnameModel $record, DeleteStockOpnameAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Stock Opname']));
    }
}
