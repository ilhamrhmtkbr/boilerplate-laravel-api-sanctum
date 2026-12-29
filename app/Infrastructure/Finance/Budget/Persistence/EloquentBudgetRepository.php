<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Budget\Persistence;

use App\Domain\Finance\Budget\Entities\Budget;
use App\Domain\Finance\Budget\Exceptions\BudgetNotFoundException;
use App\Domain\Finance\Budget\Repositories\BudgetRepositoryInterface;
use App\Infrastructure\Finance\Budget\Models\BudgetModel;

class EloquentBudgetRepository implements BudgetRepositoryInterface
{
    public function findById(int $id): ?Budget
    {
        $record = BudgetModel::query()->find($id);

        return $record === null ? null : BudgetMapper::toEntity($record);
    }

    public function findOrFail(int $id): Budget
    {
        return $this->findById($id) ?? throw BudgetNotFoundException::withId($id);
    }

    public function save(Budget $entity): Budget
    {
        $record = $entity->id() === null
            ? new BudgetModel
            : BudgetModel::query()->find($entity->id())
                ?? throw BudgetNotFoundException::withId($entity->id());

        $record->fill(BudgetMapper::toAttributes($entity))->save();

        return BudgetMapper::toEntity($record->refresh());
    }

    public function delete(Budget $entity): void
    {
        if ($entity->id() !== null) {
            BudgetModel::query()->find($entity->id())?->delete();
        }
    }
}
