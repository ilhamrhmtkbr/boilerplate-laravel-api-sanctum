<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesReturn\Persistence;

use App\Domain\Sales\SalesReturn\Entities\SalesReturn;
use App\Domain\Sales\SalesReturn\Exceptions\SalesReturnNotFoundException;
use App\Domain\Sales\SalesReturn\Repositories\SalesReturnRepositoryInterface;
use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;

class EloquentSalesReturnRepository implements SalesReturnRepositoryInterface
{
    public function findById(int $id): ?SalesReturn
    {
        $record = SalesReturnModel::query()->find($id);

        return $record === null ? null : SalesReturnMapper::toEntity($record);
    }

    public function findOrFail(int $id): SalesReturn
    {
        return $this->findById($id) ?? throw SalesReturnNotFoundException::withId($id);
    }

    public function save(SalesReturn $entity): SalesReturn
    {
        $record = $entity->id() === null
            ? new SalesReturnModel
            : SalesReturnModel::query()->find($entity->id())
                ?? throw SalesReturnNotFoundException::withId($entity->id());

        $record->fill(SalesReturnMapper::toAttributes($entity))->save();

        return SalesReturnMapper::toEntity($record->refresh());
    }

    public function delete(SalesReturn $entity): void
    {
        if ($entity->id() !== null) {
            SalesReturnModel::query()->find($entity->id())?->delete();
        }
    }
}
