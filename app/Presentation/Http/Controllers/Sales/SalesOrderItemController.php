<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Application\Sales\SalesOrderItem\Actions\CreateSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\Actions\DeleteSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\Actions\GetSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\Actions\ListSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\Actions\UpdateSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\DTOs\SalesOrderItemData;
use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;
use App\Presentation\Http\Requests\Sales\SalesOrderItem\StoreSalesOrderItemRequest;
use App\Presentation\Http\Requests\Sales\SalesOrderItem\UpdateSalesOrderItemRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Sales\SalesOrderItemResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class SalesOrderItemController
{
    public function index(ListRequest $request, ListSalesOrderItemAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            SalesOrderItemResource::class,
        );
    }

    public function store(StoreSalesOrderItemRequest $request, CreateSalesOrderItemAction $action): JsonResponse
    {
        $entity = $action->handle(SalesOrderItemData::fromArray($request->validated()));

        return ApiResponse::success(new SalesOrderItemResource($entity), __(':name created.', ['name' => 'Sales Order Item']), 201);
    }

    public function show(SalesOrderItemModel $record, GetSalesOrderItemAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new SalesOrderItemResource($entity));
    }

    public function update(SalesOrderItemModel $record, UpdateSalesOrderItemRequest $request, UpdateSalesOrderItemAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), SalesOrderItemData::fromArray($request->validated()));

        return ApiResponse::success(new SalesOrderItemResource($entity), __(':name updated.', ['name' => 'Sales Order Item']));
    }

    public function destroy(SalesOrderItemModel $record, DeleteSalesOrderItemAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Sales Order Item']));
    }
}
