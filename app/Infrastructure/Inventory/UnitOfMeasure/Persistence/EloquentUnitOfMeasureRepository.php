<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\UnitOfMeasure\Persistence;

use App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure;
use App\Domain\Inventory\UnitOfMeasure\Exceptions\UnitOfMeasureNotFoundException;
use App\Domain\Inventory\UnitOfMeasure\Repositories\UnitOfMeasureRepositoryInterface;
use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;

class EloquentUnitOfMeasureRepository implements UnitOfMeasureRepositoryInterface
{
    public function findById(int $id): ?UnitOfMeasure
    {
        $record = UnitOfMeasureModel::query()->find($id);

        return $record === null ? null : UnitOfMeasureMapper::toEntity($record);
    }

    public function findOrFail(int $id): UnitOfMeasure
    {
        return $this->findById($id) ?? throw UnitOfMeasureNotFoundException::withId($id);
    }

    public function save(UnitOfMeasure $entity): UnitOfMeasure
    {
        $record = $entity->id() === null
            ? new UnitOfMeasureModel
            : UnitOfMeasureModel::query()->find($entity->id())
                ?? throw UnitOfMeasureNotFoundException::withId($entity->id());

        $record->fill(UnitOfMeasureMapper::toAttributes($entity))->save();

        return UnitOfMeasureMapper::toEntity($record->refresh());
    }

    public function delete(UnitOfMeasure $entity): void
    {
        if ($entity->id() !== null) {
            UnitOfMeasureModel::query()->find($entity->id())?->delete();
        }
    }
}
