<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\TaxRate\Persistence;

use App\Domain\Finance\TaxRate\Entities\TaxRate;
use App\Domain\Finance\TaxRate\Exceptions\TaxRateNotFoundException;
use App\Domain\Finance\TaxRate\Repositories\TaxRateRepositoryInterface;
use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;

class EloquentTaxRateRepository implements TaxRateRepositoryInterface
{
    public function findById(int $id): ?TaxRate
    {
        $record = TaxRateModel::query()->find($id);

        return $record === null ? null : TaxRateMapper::toEntity($record);
    }

    public function findOrFail(int $id): TaxRate
    {
        return $this->findById($id) ?? throw TaxRateNotFoundException::withId($id);
    }

    public function save(TaxRate $entity): TaxRate
    {
        $record = $entity->id() === null
            ? new TaxRateModel
            : TaxRateModel::query()->find($entity->id())
                ?? throw TaxRateNotFoundException::withId($entity->id());

        $record->fill(TaxRateMapper::toAttributes($entity))->save();

        return TaxRateMapper::toEntity($record->refresh());
    }

    public function delete(TaxRate $entity): void
    {
        if ($entity->id() !== null) {
            TaxRateModel::query()->find($entity->id())?->delete();
        }
    }
}
