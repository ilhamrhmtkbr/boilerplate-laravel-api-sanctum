<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrderItem\Persistence;

use App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem;
use App\Domain\Procurement\PurchaseOrderItem\Exceptions\PurchaseOrderItemNotFoundException;
use App\Domain\Procurement\PurchaseOrderItem\Repositories\PurchaseOrderItemRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;

class EloquentPurchaseOrderItemRepository implements PurchaseOrderItemRepositoryInterface
{
    public function findById(int $id): ?PurchaseOrderItem
    {
        $record = PurchaseOrderItemModel::query()->find($id);

        return $record === null ? null : PurchaseOrderItemMapper::toEntity($record);
    }

    public function findOrFail(int $id): PurchaseOrderItem
    {
        return $this->findById($id) ?? throw PurchaseOrderItemNotFoundException::withId($id);
    }

    public function save(PurchaseOrderItem $entity): PurchaseOrderItem
    {
        $record = $entity->id() === null
            ? new PurchaseOrderItemModel
            : PurchaseOrderItemModel::query()->find($entity->id())
                ?? throw PurchaseOrderItemNotFoundException::withId($entity->id());

        $record->fill(PurchaseOrderItemMapper::toAttributes($entity))->save();

        return PurchaseOrderItemMapper::toEntity($record->refresh());
    }

    public function delete(PurchaseOrderItem $entity): void
    {
        if ($entity->id() !== null) {
            PurchaseOrderItemModel::query()->find($entity->id())?->delete();
        }
    }
}
