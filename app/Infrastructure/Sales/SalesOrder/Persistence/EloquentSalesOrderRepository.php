<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrder\Persistence;

use App\Domain\Sales\SalesOrder\Entities\SalesOrder;
use App\Domain\Sales\SalesOrder\Exceptions\SalesOrderNotFoundException;
use App\Domain\Sales\SalesOrder\Repositories\SalesOrderRepositoryInterface;
use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;

class EloquentSalesOrderRepository implements SalesOrderRepositoryInterface
{
    public function findById(int $id): ?SalesOrder
    {
        $record = SalesOrderModel::query()->find($id);

        return $record === null ? null : SalesOrderMapper::toEntity($record);
    }

    public function findOrFail(int $id): SalesOrder
    {
        return $this->findById($id) ?? throw SalesOrderNotFoundException::withId($id);
    }

    public function save(SalesOrder $entity): SalesOrder
    {
        $record = $entity->id() === null
            ? new SalesOrderModel
            : SalesOrderModel::query()->find($entity->id())
                ?? throw SalesOrderNotFoundException::withId($entity->id());

        $record->fill(SalesOrderMapper::toAttributes($entity))->save();

        return SalesOrderMapper::toEntity($record->refresh());
    }

    public function delete(SalesOrder $entity): void
    {
        if ($entity->id() !== null) {
            SalesOrderModel::query()->find($entity->id())?->delete();
        }
    }
}
