<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\PriceList\Persistence;

use App\Domain\Sales\PriceList\Entities\PriceList;
use App\Domain\Sales\PriceList\Exceptions\PriceListNotFoundException;
use App\Domain\Sales\PriceList\Repositories\PriceListRepositoryInterface;
use App\Infrastructure\Sales\PriceList\Models\PriceListModel;

class EloquentPriceListRepository implements PriceListRepositoryInterface
{
    public function findById(int $id): ?PriceList
    {
        $record = PriceListModel::query()->find($id);

        return $record === null ? null : PriceListMapper::toEntity($record);
    }

    public function findOrFail(int $id): PriceList
    {
        return $this->findById($id) ?? throw PriceListNotFoundException::withId($id);
    }

    public function save(PriceList $entity): PriceList
    {
        $record = $entity->id() === null
            ? new PriceListModel
            : PriceListModel::query()->find($entity->id())
                ?? throw PriceListNotFoundException::withId($entity->id());

        $record->fill(PriceListMapper::toAttributes($entity))->save();

        return PriceListMapper::toEntity($record->refresh());
    }

    public function delete(PriceList $entity): void
    {
        if ($entity->id() !== null) {
            PriceListModel::query()->find($entity->id())?->delete();
        }
    }
}
