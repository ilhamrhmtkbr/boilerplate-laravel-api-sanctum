<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Application\Procurement\PurchaseOrder\Actions\CreatePurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\Actions\DeletePurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\Actions\GetPurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\Actions\ListPurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\Actions\UpdatePurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\DTOs\PurchaseOrderData;
use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;
use App\Presentation\Http\Requests\Procurement\PurchaseOrder\StorePurchaseOrderRequest;
use App\Presentation\Http\Requests\Procurement\PurchaseOrder\UpdatePurchaseOrderRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Procurement\PurchaseOrderResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PurchaseOrderController
{
    public function index(ListRequest $request, ListPurchaseOrderAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PurchaseOrderResource::class,
        );
    }

    public function store(StorePurchaseOrderRequest $request, CreatePurchaseOrderAction $action): JsonResponse
    {
        $entity = $action->handle(PurchaseOrderData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseOrderResource($entity), __(':name created.', ['name' => 'Purchase Order']), 201);
    }

    public function show(PurchaseOrderModel $record, GetPurchaseOrderAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PurchaseOrderResource($entity));
    }

    public function update(PurchaseOrderModel $record, UpdatePurchaseOrderRequest $request, UpdatePurchaseOrderAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PurchaseOrderData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseOrderResource($entity), __(':name updated.', ['name' => 'Purchase Order']));
    }

    public function destroy(PurchaseOrderModel $record, DeletePurchaseOrderAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Purchase Order']));
    }
}
