<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockMovement\Persistence;

use App\Domain\Inventory\StockMovement\Entities\StockMovement;
use App\Domain\Inventory\StockMovement\Exceptions\StockMovementNotFoundException;
use App\Domain\Inventory\StockMovement\Repositories\StockMovementRepositoryInterface;
use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;

class EloquentStockMovementRepository implements StockMovementRepositoryInterface
{
    public function findById(int $id): ?StockMovement
    {
        $record = StockMovementModel::query()->find($id);

        return $record === null ? null : StockMovementMapper::toEntity($record);
    }

    public function findOrFail(int $id): StockMovement
    {
        return $this->findById($id) ?? throw StockMovementNotFoundException::withId($id);
    }

    public function save(StockMovement $entity): StockMovement
    {
        $record = $entity->id() === null
            ? new StockMovementModel
            : StockMovementModel::query()->find($entity->id())
                ?? throw StockMovementNotFoundException::withId($entity->id());

        $record->fill(StockMovementMapper::toAttributes($entity))->save();

        return StockMovementMapper::toEntity($record->refresh());
    }

    public function delete(StockMovement $entity): void
    {
        if ($entity->id() !== null) {
            StockMovementModel::query()->find($entity->id())?->delete();
        }
    }
}
