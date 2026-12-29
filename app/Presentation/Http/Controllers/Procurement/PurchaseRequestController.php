<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Application\Procurement\PurchaseRequest\Actions\CreatePurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\Actions\DeletePurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\Actions\GetPurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\Actions\ListPurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\Actions\UpdatePurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\DTOs\PurchaseRequestData;
use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;
use App\Presentation\Http\Requests\Procurement\PurchaseRequest\StorePurchaseRequestRequest;
use App\Presentation\Http\Requests\Procurement\PurchaseRequest\UpdatePurchaseRequestRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Procurement\PurchaseRequestResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PurchaseRequestController
{
    public function index(ListRequest $request, ListPurchaseRequestAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PurchaseRequestResource::class,
        );
    }

    public function store(StorePurchaseRequestRequest $request, CreatePurchaseRequestAction $action): JsonResponse
    {
        $entity = $action->handle(PurchaseRequestData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseRequestResource($entity), __(':name created.', ['name' => 'Purchase Request']), 201);
    }

    public function show(PurchaseRequestModel $record, GetPurchaseRequestAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PurchaseRequestResource($entity));
    }

    public function update(PurchaseRequestModel $record, UpdatePurchaseRequestRequest $request, UpdatePurchaseRequestAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PurchaseRequestData::fromArray($request->validated()));

        return ApiResponse::success(new PurchaseRequestResource($entity), __(':name updated.', ['name' => 'Purchase Request']));
    }

    public function destroy(PurchaseRequestModel $record, DeletePurchaseRequestAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Purchase Request']));
    }
}
