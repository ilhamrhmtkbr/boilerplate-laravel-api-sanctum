<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Application\Sales\SalesReturn\Actions\CreateSalesReturnAction;
use App\Application\Sales\SalesReturn\Actions\DeleteSalesReturnAction;
use App\Application\Sales\SalesReturn\Actions\GetSalesReturnAction;
use App\Application\Sales\SalesReturn\Actions\ListSalesReturnAction;
use App\Application\Sales\SalesReturn\Actions\UpdateSalesReturnAction;
use App\Application\Sales\SalesReturn\DTOs\SalesReturnData;
use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;
use App\Presentation\Http\Requests\Sales\SalesReturn\StoreSalesReturnRequest;
use App\Presentation\Http\Requests\Sales\SalesReturn\UpdateSalesReturnRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Sales\SalesReturnResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class SalesReturnController
{
    public function index(ListRequest $request, ListSalesReturnAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            SalesReturnResource::class,
        );
    }

    public function store(StoreSalesReturnRequest $request, CreateSalesReturnAction $action): JsonResponse
    {
        $entity = $action->handle(SalesReturnData::fromArray($request->validated()));

        return ApiResponse::success(new SalesReturnResource($entity), __(':name created.', ['name' => 'Sales Return']), 201);
    }

    public function show(SalesReturnModel $record, GetSalesReturnAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new SalesReturnResource($entity));
    }

    public function update(SalesReturnModel $record, UpdateSalesReturnRequest $request, UpdateSalesReturnAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), SalesReturnData::fromArray($request->validated()));

        return ApiResponse::success(new SalesReturnResource($entity), __(':name updated.', ['name' => 'Sales Return']));
    }

    public function destroy(SalesReturnModel $record, DeleteSalesReturnAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Sales Return']));
    }
}
