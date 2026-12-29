<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Application\Sales\SalesOrder\Actions\CreateSalesOrderAction;
use App\Application\Sales\SalesOrder\Actions\DeleteSalesOrderAction;
use App\Application\Sales\SalesOrder\Actions\GetSalesOrderAction;
use App\Application\Sales\SalesOrder\Actions\ListSalesOrderAction;
use App\Application\Sales\SalesOrder\Actions\UpdateSalesOrderAction;
use App\Application\Sales\SalesOrder\DTOs\SalesOrderData;
use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;
use App\Presentation\Http\Requests\Sales\SalesOrder\StoreSalesOrderRequest;
use App\Presentation\Http\Requests\Sales\SalesOrder\UpdateSalesOrderRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Sales\SalesOrderResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class SalesOrderController
{
    public function index(ListRequest $request, ListSalesOrderAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            SalesOrderResource::class,
        );
    }

    public function store(StoreSalesOrderRequest $request, CreateSalesOrderAction $action): JsonResponse
    {
        $entity = $action->handle(SalesOrderData::fromArray($request->validated()));

        return ApiResponse::success(new SalesOrderResource($entity), __(':name created.', ['name' => 'Sales Order']), 201);
    }

    public function show(SalesOrderModel $record, GetSalesOrderAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new SalesOrderResource($entity));
    }

    public function update(SalesOrderModel $record, UpdateSalesOrderRequest $request, UpdateSalesOrderAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), SalesOrderData::fromArray($request->validated()));

        return ApiResponse::success(new SalesOrderResource($entity), __(':name updated.', ['name' => 'Sales Order']));
    }

    public function destroy(SalesOrderModel $record, DeleteSalesOrderAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Sales Order']));
    }
}
