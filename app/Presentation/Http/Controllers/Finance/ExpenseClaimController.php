<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\ExpenseClaim\Actions\CreateExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\Actions\DeleteExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\Actions\GetExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\Actions\ListExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\Actions\UpdateExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\DTOs\ExpenseClaimData;
use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;
use App\Presentation\Http\Requests\Finance\ExpenseClaim\StoreExpenseClaimRequest;
use App\Presentation\Http\Requests\Finance\ExpenseClaim\UpdateExpenseClaimRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\ExpenseClaimResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ExpenseClaimController
{
    public function index(ListRequest $request, ListExpenseClaimAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ExpenseClaimResource::class,
        );
    }

    public function store(StoreExpenseClaimRequest $request, CreateExpenseClaimAction $action): JsonResponse
    {
        $entity = $action->handle(ExpenseClaimData::fromArray($request->validated()));

        return ApiResponse::success(new ExpenseClaimResource($entity), __(':name created.', ['name' => 'Expense Claim']), 201);
    }

    public function show(ExpenseClaimModel $record, GetExpenseClaimAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ExpenseClaimResource($entity));
    }

    public function update(ExpenseClaimModel $record, UpdateExpenseClaimRequest $request, UpdateExpenseClaimAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ExpenseClaimData::fromArray($request->validated()));

        return ApiResponse::success(new ExpenseClaimResource($entity), __(':name updated.', ['name' => 'Expense Claim']));
    }

    public function destroy(ExpenseClaimModel $record, DeleteExpenseClaimAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Expense Claim']));
    }
}
