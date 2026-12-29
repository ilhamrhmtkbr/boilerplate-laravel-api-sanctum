<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\TrialBalance\Persistence;

use App\Domain\Accounting\TrialBalance\Entities\TrialBalance;
use App\Domain\Accounting\TrialBalance\Exceptions\TrialBalanceNotFoundException;
use App\Domain\Accounting\TrialBalance\Repositories\TrialBalanceRepositoryInterface;
use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;

class EloquentTrialBalanceRepository implements TrialBalanceRepositoryInterface
{
    public function findById(int $id): ?TrialBalance
    {
        $record = TrialBalanceModel::query()->find($id);

        return $record === null ? null : TrialBalanceMapper::toEntity($record);
    }

    public function findOrFail(int $id): TrialBalance
    {
        return $this->findById($id) ?? throw TrialBalanceNotFoundException::withId($id);
    }

    public function save(TrialBalance $entity): TrialBalance
    {
        $record = $entity->id() === null
            ? new TrialBalanceModel
            : TrialBalanceModel::query()->find($entity->id())
                ?? throw TrialBalanceNotFoundException::withId($entity->id());

        $record->fill(TrialBalanceMapper::toAttributes($entity))->save();

        return TrialBalanceMapper::toEntity($record->refresh());
    }

    public function delete(TrialBalance $entity): void
    {
        if ($entity->id() !== null) {
            TrialBalanceModel::query()->find($entity->id())?->delete();
        }
    }
}
