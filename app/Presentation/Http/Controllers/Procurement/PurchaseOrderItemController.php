<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Application\Procurement\PurchaseOrderItem\Actions\CreatePurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\DeletePurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\GetPurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\ListPurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\UpdatePurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\DTOs\PurchaseOrderItemData;
use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;
use App\Presentation\Http\Requests\Procurement\PurchaseOrderItem\StorePurchaseOrderItemRequest;
use App\Presentation\Http\Requests\Procurement\PurchaseOrderItem\UpdatePurchaseOrderItemRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Procurement\PurchaseOrderItemResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PurchaseOrderItemController
{
    public function index(ListRequest $request, ListPurchaseOrderItemAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PurchaseOrderItemResource::class,
        );
    }

    public function store(StorePurchaseOrderItemRequest $request, CreatePurchaseOrderItemAction $action): JsonResponse
    {
        $entity = $action->handle(PurchaseOrderItemData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseOrderItemResource($entity), __(':name created.', ['name' => 'Purchase Order Item']), 201);
    }

    public function show(PurchaseOrderItemModel $record, GetPurchaseOrderItemAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PurchaseOrderItemResource($entity));
    }

    public function update(PurchaseOrderItemModel $record, UpdatePurchaseOrderItemRequest $request, UpdatePurchaseOrderItemAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PurchaseOrderItemData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseOrderItemResource($entity), __(':name updated.', ['name' => 'Purchase Order Item']));
    }

    public function destroy(PurchaseOrderItemModel $record, DeletePurchaseOrderItemAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Purchase Order Item']));
    }
}
