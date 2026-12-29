<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Currency\Persistence;

use App\Domain\Finance\Currency\Entities\Currency;
use App\Domain\Finance\Currency\Exceptions\CurrencyNotFoundException;
use App\Domain\Finance\Currency\Repositories\CurrencyRepositoryInterface;
use App\Infrastructure\Finance\Currency\Models\CurrencyModel;

class EloquentCurrencyRepository implements CurrencyRepositoryInterface
{
    public function findById(int $id): ?Currency
    {
        $record = CurrencyModel::query()->find($id);

        return $record === null ? null : CurrencyMapper::toEntity($record);
    }

    public function findOrFail(int $id): Currency
    {
        return $this->findById($id) ?? throw CurrencyNotFoundException::withId($id);
    }

    public function save(Currency $entity): Currency
    {
        $record = $entity->id() === null
            ? new CurrencyModel
            : CurrencyModel::query()->find($entity->id())
                ?? throw CurrencyNotFoundException::withId($entity->id());

        $record->fill(CurrencyMapper::toAttributes($entity))->save();

        return CurrencyMapper::toEntity($record->refresh());
    }

    public function delete(Currency $entity): void
    {
        if ($entity->id() !== null) {
            CurrencyModel::query()->find($entity->id())?->delete();
        }
    }
}
