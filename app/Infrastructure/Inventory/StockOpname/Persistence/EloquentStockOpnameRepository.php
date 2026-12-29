<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockOpname\Persistence;

use App\Domain\Inventory\StockOpname\Entities\StockOpname;
use App\Domain\Inventory\StockOpname\Exceptions\StockOpnameNotFoundException;
use App\Domain\Inventory\StockOpname\Repositories\StockOpnameRepositoryInterface;
use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;

class EloquentStockOpnameRepository implements StockOpnameRepositoryInterface
{
    public function findById(int $id): ?StockOpname
    {
        $record = StockOpnameModel::query()->find($id);

        return $record === null ? null : StockOpnameMapper::toEntity($record);
    }

    public function findOrFail(int $id): StockOpname
    {
        return $this->findById($id) ?? throw StockOpnameNotFoundException::withId($id);
    }

    public function save(StockOpname $entity): StockOpname
    {
        $record = $entity->id() === null
            ? new StockOpnameModel
            : StockOpnameModel::query()->find($entity->id())
                ?? throw StockOpnameNotFoundException::withId($entity->id());

        $record->fill(StockOpnameMapper::toAttributes($entity))->save();

        return StockOpnameMapper::toEntity($record->refresh());
    }

    public function delete(StockOpname $entity): void
    {
        if ($entity->id() !== null) {
            StockOpnameModel::query()->find($entity->id())?->delete();
        }
    }
}
