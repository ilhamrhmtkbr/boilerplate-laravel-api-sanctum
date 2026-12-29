<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inventory;

use App\Application\Inventory\UnitOfMeasure\Actions\CreateUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\Actions\DeleteUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\Actions\GetUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\Actions\ListUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\Actions\UpdateUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\DTOs\UnitOfMeasureData;
use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;
use App\Presentation\Http\Requests\Inventory\UnitOfMeasure\StoreUnitOfMeasureRequest;
use App\Presentation\Http\Requests\Inventory\UnitOfMeasure\UpdateUnitOfMeasureRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Inventory\UnitOfMeasureResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class UnitOfMeasureController
{
    public function index(ListRequest $request, ListUnitOfMeasureAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            UnitOfMeasureResource::class,
        );
    }

    public function store(StoreUnitOfMeasureRequest $request, CreateUnitOfMeasureAction $action): JsonResponse
    {
        $entity = $action->handle(UnitOfMeasureData::fromArray($request->validated()));

        return ApiResponse::success(new UnitOfMeasureResource($entity), __(':name created.', ['name' => 'Unit Of Measure']), 201);
    }

    public function show(UnitOfMeasureModel $record, GetUnitOfMeasureAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new UnitOfMeasureResource($entity));
    }

    public function update(UnitOfMeasureModel $record, UpdateUnitOfMeasureRequest $request, UpdateUnitOfMeasureAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), UnitOfMeasureData::fromArray($request->validated()));

        return ApiResponse::success(new UnitOfMeasureResource($entity), __(':name updated.', ['name' => 'Unit Of Measure']));
    }

    public function destroy(UnitOfMeasureModel $record, DeleteUnitOfMeasureAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Unit Of Measure']));
    }
}
