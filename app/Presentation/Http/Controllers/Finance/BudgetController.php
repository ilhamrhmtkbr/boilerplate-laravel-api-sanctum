<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\Budget\Actions\CreateBudgetAction;
use App\Application\Finance\Budget\Actions\DeleteBudgetAction;
use App\Application\Finance\Budget\Actions\GetBudgetAction;
use App\Application\Finance\Budget\Actions\ListBudgetAction;
use App\Application\Finance\Budget\Actions\UpdateBudgetAction;
use App\Application\Finance\Budget\DTOs\BudgetData;
use App\Infrastructure\Finance\Budget\Models\BudgetModel;
use App\Presentation\Http\Requests\Finance\Budget\StoreBudgetRequest;
use App\Presentation\Http\Requests\Finance\Budget\UpdateBudgetRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\BudgetResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class BudgetController
{
    public function index(ListRequest $request, ListBudgetAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            BudgetResource::class,
        );
    }

    public function store(StoreBudgetRequest $request, CreateBudgetAction $action): JsonResponse
    {
        $entity = $action->handle(BudgetData::fromArray($request->validated()));

        return ApiResponse::success(new BudgetResource($entity), __(':name created.', ['name' => 'Budget']), 201);
    }

    public function show(BudgetModel $record, GetBudgetAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new BudgetResource($entity));
    }

    public function update(BudgetModel $record, UpdateBudgetRequest $request, UpdateBudgetAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), BudgetData::fromArray($request->validated()));

        return ApiResponse::success(new BudgetResource($entity), __(':name updated.', ['name' => 'Budget']));
    }

    public function destroy(BudgetModel $record, DeleteBudgetAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Budget']));
    }
}
