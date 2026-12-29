<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Application\Sales\DeliveryOrder\Actions\CreateDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\Actions\DeleteDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\Actions\GetDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\Actions\ListDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\Actions\UpdateDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\DTOs\DeliveryOrderData;
use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;
use App\Presentation\Http\Requests\Sales\DeliveryOrder\StoreDeliveryOrderRequest;
use App\Presentation\Http\Requests\Sales\DeliveryOrder\UpdateDeliveryOrderRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Sales\DeliveryOrderResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class DeliveryOrderController
{
    public function index(ListRequest $request, ListDeliveryOrderAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            DeliveryOrderResource::class,
        );
    }

    public function store(StoreDeliveryOrderRequest $request, CreateDeliveryOrderAction $action): JsonResponse
    {
        $entity = $action->handle(DeliveryOrderData::fromArray($request->validated()));

        return ApiResponse::success(new DeliveryOrderResource($entity), __(':name created.', ['name' => 'Delivery Order']), 201);
    }

    public function show(DeliveryOrderModel $record, GetDeliveryOrderAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new DeliveryOrderResource($entity));
    }

    public function update(DeliveryOrderModel $record, UpdateDeliveryOrderRequest $request, UpdateDeliveryOrderAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), DeliveryOrderData::fromArray($request->validated()));

        return ApiResponse::success(new DeliveryOrderResource($entity), __(':name updated.', ['name' => 'Delivery Order']));
    }

    public function destroy(DeliveryOrderModel $record, DeleteDeliveryOrderAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Delivery Order']));
    }
}
