<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseReturn\Persistence;

use App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn;
use App\Domain\Procurement\PurchaseReturn\Exceptions\PurchaseReturnNotFoundException;
use App\Domain\Procurement\PurchaseReturn\Repositories\PurchaseReturnRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;

class EloquentPurchaseReturnRepository implements PurchaseReturnRepositoryInterface
{
    public function findById(int $id): ?PurchaseReturn
    {
        $record = PurchaseReturnModel::query()->find($id);

        return $record === null ? null : PurchaseReturnMapper::toEntity($record);
    }

    public function findOrFail(int $id): PurchaseReturn
    {
        return $this->findById($id) ?? throw PurchaseReturnNotFoundException::withId($id);
    }

    public function save(PurchaseReturn $entity): PurchaseReturn
    {
        $record = $entity->id() === null
            ? new PurchaseReturnModel
            : PurchaseReturnModel::query()->find($entity->id())
                ?? throw PurchaseReturnNotFoundException::withId($entity->id());

        $record->fill(PurchaseReturnMapper::toAttributes($entity))->save();

        return PurchaseReturnMapper::toEntity($record->refresh());
    }

    public function delete(PurchaseReturn $entity): void
    {
        if ($entity->id() !== null) {
            PurchaseReturnModel::query()->find($entity->id())?->delete();
        }
    }
}
