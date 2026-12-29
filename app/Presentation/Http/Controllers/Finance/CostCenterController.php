<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\CostCenter\Actions\CreateCostCenterAction;
use App\Application\Finance\CostCenter\Actions\DeleteCostCenterAction;
use App\Application\Finance\CostCenter\Actions\GetCostCenterAction;
use App\Application\Finance\CostCenter\Actions\ListCostCenterAction;
use App\Application\Finance\CostCenter\Actions\UpdateCostCenterAction;
use App\Application\Finance\CostCenter\DTOs\CostCenterData;
use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;
use App\Presentation\Http\Requests\Finance\CostCenter\StoreCostCenterRequest;
use App\Presentation\Http\Requests\Finance\CostCenter\UpdateCostCenterRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\CostCenterResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class CostCenterController
{
    public function index(ListRequest $request, ListCostCenterAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            CostCenterResource::class,
        );
    }

    public function store(StoreCostCenterRequest $request, CreateCostCenterAction $action): JsonResponse
    {
        $entity = $action->handle(CostCenterData::fromArray($request->validated()));

        return ApiResponse::success(new CostCenterResource($entity), __(':name created.', ['name' => 'Cost Center']), 201);
    }

    public function show(CostCenterModel $record, GetCostCenterAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new CostCenterResource($entity));
    }

    public function update(CostCenterModel $record, UpdateCostCenterRequest $request, UpdateCostCenterAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), CostCenterData::fromArray($request->validated()));

        return ApiResponse::success(new CostCenterResource($entity), __(':name updated.', ['name' => 'Cost Center']));
    }

    public function destroy(CostCenterModel $record, DeleteCostCenterAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Cost Center']));
    }
}
