<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Warehouse\Persistence;

use App\Domain\Inventory\Warehouse\Entities\Warehouse;
use App\Domain\Inventory\Warehouse\Exceptions\WarehouseNotFoundException;
use App\Domain\Inventory\Warehouse\Repositories\WarehouseRepositoryInterface;
use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;

class EloquentWarehouseRepository implements WarehouseRepositoryInterface
{
    public function findById(int $id): ?Warehouse
    {
        $record = WarehouseModel::query()->find($id);

        return $record === null ? null : WarehouseMapper::toEntity($record);
    }

    public function findOrFail(int $id): Warehouse
    {
        return $this->findById($id) ?? throw WarehouseNotFoundException::withId($id);
    }

    public function save(Warehouse $entity): Warehouse
    {
        $record = $entity->id() === null
            ? new WarehouseModel
            : WarehouseModel::query()->find($entity->id())
                ?? throw WarehouseNotFoundException::withId($entity->id());

        $record->fill(WarehouseMapper::toAttributes($entity))->save();

        return WarehouseMapper::toEntity($record->refresh());
    }

    public function delete(Warehouse $entity): void
    {
        if ($entity->id() !== null) {
            WarehouseModel::query()->find($entity->id())?->delete();
        }
    }
}
