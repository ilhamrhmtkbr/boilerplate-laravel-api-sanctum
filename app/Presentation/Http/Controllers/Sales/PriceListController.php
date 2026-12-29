<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Application\Sales\PriceList\Actions\CreatePriceListAction;
use App\Application\Sales\PriceList\Actions\DeletePriceListAction;
use App\Application\Sales\PriceList\Actions\GetPriceListAction;
use App\Application\Sales\PriceList\Actions\ListPriceListAction;
use App\Application\Sales\PriceList\Actions\UpdatePriceListAction;
use App\Application\Sales\PriceList\DTOs\PriceListData;
use App\Infrastructure\Sales\PriceList\Models\PriceListModel;
use App\Presentation\Http\Requests\Sales\PriceList\StorePriceListRequest;
use App\Presentation\Http\Requests\Sales\PriceList\UpdatePriceListRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Sales\PriceListResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PriceListController
{
    public function index(ListRequest $request, ListPriceListAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PriceListResource::class,
        );
    }

    public function store(StorePriceListRequest $request, CreatePriceListAction $action): JsonResponse
    {
        $entity = $action->handle(PriceListData::fromArray($request->validated()));

        return ApiResponse::success(new PriceListResource($entity), __(':name created.', ['name' => 'Price List']), 201);
    }

    public function show(PriceListModel $record, GetPriceListAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PriceListResource($entity));
    }

    public function update(PriceListModel $record, UpdatePriceListRequest $request, UpdatePriceListAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PriceListData::fromArray($request->validated()));

        return ApiResponse::success(new PriceListResource($entity), __(':name updated.', ['name' => 'Price List']));
    }

    public function destroy(PriceListModel $record, DeletePriceListAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Price List']));
    }
}
