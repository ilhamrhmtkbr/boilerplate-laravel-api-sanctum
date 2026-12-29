<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\ExpenseClaim\Persistence;

use App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim;
use App\Domain\Finance\ExpenseClaim\Exceptions\ExpenseClaimNotFoundException;
use App\Domain\Finance\ExpenseClaim\Repositories\ExpenseClaimRepositoryInterface;
use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;

class EloquentExpenseClaimRepository implements ExpenseClaimRepositoryInterface
{
    public function findById(int $id): ?ExpenseClaim
    {
        $record = ExpenseClaimModel::query()->find($id);

        return $record === null ? null : ExpenseClaimMapper::toEntity($record);
    }

    public function findOrFail(int $id): ExpenseClaim
    {
        return $this->findById($id) ?? throw ExpenseClaimNotFoundException::withId($id);
    }

    public function save(ExpenseClaim $entity): ExpenseClaim
    {
        $record = $entity->id() === null
            ? new ExpenseClaimModel
            : ExpenseClaimModel::query()->find($entity->id())
                ?? throw ExpenseClaimNotFoundException::withId($entity->id());

        $record->fill(ExpenseClaimMapper::toAttributes($entity))->save();

        return ExpenseClaimMapper::toEntity($record->refresh());
    }

    public function delete(ExpenseClaim $entity): void
    {
        if ($entity->id() !== null) {
            ExpenseClaimModel::query()->find($entity->id())?->delete();
        }
    }
}
