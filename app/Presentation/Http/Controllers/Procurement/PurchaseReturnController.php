<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Application\Procurement\PurchaseReturn\Actions\CreatePurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\Actions\DeletePurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\Actions\GetPurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\Actions\ListPurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\Actions\UpdatePurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\DTOs\PurchaseReturnData;
use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;
use App\Presentation\Http\Requests\Procurement\PurchaseReturn\StorePurchaseReturnRequest;
use App\Presentation\Http\Requests\Procurement\PurchaseReturn\UpdatePurchaseReturnRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Procurement\PurchaseReturnResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PurchaseReturnController
{
    public function index(ListRequest $request, ListPurchaseReturnAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PurchaseReturnResource::class,
        );
    }

    public function store(StorePurchaseReturnRequest $request, CreatePurchaseReturnAction $action): JsonResponse
    {
        $entity = $action->handle(PurchaseReturnData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseReturnResource($entity), __(':name created.', ['name' => 'Purchase Return']), 201);
    }

    public function show(PurchaseReturnModel $record, GetPurchaseReturnAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PurchaseReturnResource($entity));
    }

    public function update(PurchaseReturnModel $record, UpdatePurchaseReturnRequest $request, UpdatePurchaseReturnAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PurchaseReturnData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseReturnResource($entity), __(':name updated.', ['name' => 'Purchase Return']));
    }

    public function destroy(PurchaseReturnModel $record, DeletePurchaseReturnAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Purchase Return']));
    }
}
