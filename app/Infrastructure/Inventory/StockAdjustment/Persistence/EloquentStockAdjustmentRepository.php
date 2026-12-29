<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockAdjustment\Persistence;

use App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment;
use App\Domain\Inventory\StockAdjustment\Exceptions\StockAdjustmentNotFoundException;
use App\Domain\Inventory\StockAdjustment\Repositories\StockAdjustmentRepositoryInterface;
use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;

class EloquentStockAdjustmentRepository implements StockAdjustmentRepositoryInterface
{
    public function findById(int $id): ?StockAdjustment
    {
        $record = StockAdjustmentModel::query()->find($id);

        return $record === null ? null : StockAdjustmentMapper::toEntity($record);
    }

    public function findOrFail(int $id): StockAdjustment
    {
        return $this->findById($id) ?? throw StockAdjustmentNotFoundException::withId($id);
    }

    public function save(StockAdjustment $entity): StockAdjustment
    {
        $record = $entity->id() === null
            ? new StockAdjustmentModel
            : StockAdjustmentModel::query()->find($entity->id())
                ?? throw StockAdjustmentNotFoundException::withId($entity->id());

        $record->fill(StockAdjustmentMapper::toAttributes($entity))->save();

        return StockAdjustmentMapper::toEntity($record->refresh());
    }

    public function delete(StockAdjustment $entity): void
    {
        if ($entity->id() !== null) {
            StockAdjustmentModel::query()->find($entity->id())?->delete();
        }
    }
}
