<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\DeliveryOrder\Persistence;

use App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder;
use App\Domain\Sales\DeliveryOrder\Exceptions\DeliveryOrderNotFoundException;
use App\Domain\Sales\DeliveryOrder\Repositories\DeliveryOrderRepositoryInterface;
use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;

class EloquentDeliveryOrderRepository implements DeliveryOrderRepositoryInterface
{
    public function findById(int $id): ?DeliveryOrder
    {
        $record = DeliveryOrderModel::query()->find($id);

        return $record === null ? null : DeliveryOrderMapper::toEntity($record);
    }

    public function findOrFail(int $id): DeliveryOrder
    {
        return $this->findById($id) ?? throw DeliveryOrderNotFoundException::withId($id);
    }

    public function save(DeliveryOrder $entity): DeliveryOrder
    {
        $record = $entity->id() === null
            ? new DeliveryOrderModel
            : DeliveryOrderModel::query()->find($entity->id())
                ?? throw DeliveryOrderNotFoundException::withId($entity->id());

        $record->fill(DeliveryOrderMapper::toAttributes($entity))->save();

        return DeliveryOrderMapper::toEntity($record->refresh());
    }

    public function delete(DeliveryOrder $entity): void
    {
        if ($entity->id() !== null) {
            DeliveryOrderModel::query()->find($entity->id())?->delete();
        }
    }
}
