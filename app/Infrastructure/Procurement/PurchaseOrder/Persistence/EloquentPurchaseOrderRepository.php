<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrder\Persistence;

use App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder;
use App\Domain\Procurement\PurchaseOrder\Exceptions\PurchaseOrderNotFoundException;
use App\Domain\Procurement\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;

class EloquentPurchaseOrderRepository implements PurchaseOrderRepositoryInterface
{
    public function findById(int $id): ?PurchaseOrder
    {
        $record = PurchaseOrderModel::query()->find($id);

        return $record === null ? null : PurchaseOrderMapper::toEntity($record);
    }

    public function findOrFail(int $id): PurchaseOrder
    {
        return $this->findById($id) ?? throw PurchaseOrderNotFoundException::withId($id);
    }

    public function save(PurchaseOrder $entity): PurchaseOrder
    {
        $record = $entity->id() === null
            ? new PurchaseOrderModel
            : PurchaseOrderModel::query()->find($entity->id())
                ?? throw PurchaseOrderNotFoundException::withId($entity->id());

        $record->fill(PurchaseOrderMapper::toAttributes($entity))->save();

        return PurchaseOrderMapper::toEntity($record->refresh());
    }

    public function delete(PurchaseOrder $entity): void
    {
        if ($entity->id() !== null) {
            PurchaseOrderModel::query()->find($entity->id())?->delete();
        }
    }
}
