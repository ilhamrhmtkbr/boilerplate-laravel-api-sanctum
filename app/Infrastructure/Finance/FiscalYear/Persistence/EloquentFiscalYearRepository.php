<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\FiscalYear\Persistence;

use App\Domain\Finance\FiscalYear\Entities\FiscalYear;
use App\Domain\Finance\FiscalYear\Exceptions\FiscalYearNotFoundException;
use App\Domain\Finance\FiscalYear\Repositories\FiscalYearRepositoryInterface;
use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;

class EloquentFiscalYearRepository implements FiscalYearRepositoryInterface
{
    public function findById(int $id): ?FiscalYear
    {
        $record = FiscalYearModel::query()->find($id);

        return $record === null ? null : FiscalYearMapper::toEntity($record);
    }

    public function findOrFail(int $id): FiscalYear
    {
        return $this->findById($id) ?? throw FiscalYearNotFoundException::withId($id);
    }

    public function save(FiscalYear $entity): FiscalYear
    {
        $record = $entity->id() === null
            ? new FiscalYearModel
            : FiscalYearModel::query()->find($entity->id())
                ?? throw FiscalYearNotFoundException::withId($entity->id());

        $record->fill(FiscalYearMapper::toAttributes($entity))->save();

        return FiscalYearMapper::toEntity($record->refresh());
    }

    public function delete(FiscalYear $entity): void
    {
        if ($entity->id() !== null) {
            FiscalYearModel::query()->find($entity->id())?->delete();
        }
    }
}
