<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrderItem\Persistence;

use App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem;
use App\Domain\Sales\SalesOrderItem\Exceptions\SalesOrderItemNotFoundException;
use App\Domain\Sales\SalesOrderItem\Repositories\SalesOrderItemRepositoryInterface;
use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;

class EloquentSalesOrderItemRepository implements SalesOrderItemRepositoryInterface
{
    public function findById(int $id): ?SalesOrderItem
    {
        $record = SalesOrderItemModel::query()->find($id);

        return $record === null ? null : SalesOrderItemMapper::toEntity($record);
    }

    public function findOrFail(int $id): SalesOrderItem
    {
        return $this->findById($id) ?? throw SalesOrderItemNotFoundException::withId($id);
    }

    public function save(SalesOrderItem $entity): SalesOrderItem
    {
        $record = $entity->id() === null
            ? new SalesOrderItemModel
            : SalesOrderItemModel::query()->find($entity->id())
                ?? throw SalesOrderItemNotFoundException::withId($entity->id());

        $record->fill(SalesOrderItemMapper::toAttributes($entity))->save();

        return SalesOrderItemMapper::toEntity($record->refresh());
    }

    public function delete(SalesOrderItem $entity): void
    {
        if ($entity->id() !== null) {
            SalesOrderItemModel::query()->find($entity->id())?->delete();
        }
    }
}
