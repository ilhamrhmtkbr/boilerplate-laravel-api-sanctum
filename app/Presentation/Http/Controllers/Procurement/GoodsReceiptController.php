<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Application\Procurement\GoodsReceipt\Actions\CreateGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\Actions\DeleteGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\Actions\GetGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\Actions\ListGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\Actions\UpdateGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\DTOs\GoodsReceiptData;
use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;
use App\Presentation\Http\Requests\Procurement\GoodsReceipt\StoreGoodsReceiptRequest;
use App\Presentation\Http\Requests\Procurement\GoodsReceipt\UpdateGoodsReceiptRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Procurement\GoodsReceiptResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class GoodsReceiptController
{
    public function index(ListRequest $request, ListGoodsReceiptAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            GoodsReceiptResource::class,
        );
    }

    public function store(StoreGoodsReceiptRequest $request, CreateGoodsReceiptAction $action): JsonResponse
    {
        $entity = $action->handle(GoodsReceiptData::fromArray($request->validated()));

        return ApiResponse::success(new GoodsReceiptResource($entity), __(':name created.', ['name' => 'Goods Receipt']), 201);
    }

    public function show(GoodsReceiptModel $record, GetGoodsReceiptAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new GoodsReceiptResource($entity));
    }

    public function update(GoodsReceiptModel $record, UpdateGoodsReceiptRequest $request, UpdateGoodsReceiptAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), GoodsReceiptData::fromArray($request->validated()));

        return ApiResponse::success(new GoodsReceiptResource($entity), __(':name updated.', ['name' => 'Goods Receipt']));
    }

    public function destroy(GoodsReceiptModel $record, DeleteGoodsReceiptAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Goods Receipt']));
    }
}
