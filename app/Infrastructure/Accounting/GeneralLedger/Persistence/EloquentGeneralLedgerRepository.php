<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\GeneralLedger\Persistence;

use App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger;
use App\Domain\Accounting\GeneralLedger\Exceptions\GeneralLedgerNotFoundException;
use App\Domain\Accounting\GeneralLedger\Repositories\GeneralLedgerRepositoryInterface;
use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;

class EloquentGeneralLedgerRepository implements GeneralLedgerRepositoryInterface
{
    public function findById(int $id): ?GeneralLedger
    {
        $record = GeneralLedgerModel::query()->find($id);

        return $record === null ? null : GeneralLedgerMapper::toEntity($record);
    }

    public function findOrFail(int $id): GeneralLedger
    {
        return $this->findById($id) ?? throw GeneralLedgerNotFoundException::withId($id);
    }

    public function save(GeneralLedger $entity): GeneralLedger
    {
        $record = $entity->id() === null
            ? new GeneralLedgerModel
            : GeneralLedgerModel::query()->find($entity->id())
                ?? throw GeneralLedgerNotFoundException::withId($entity->id());

        $record->fill(GeneralLedgerMapper::toAttributes($entity))->save();

        return GeneralLedgerMapper::toEntity($record->refresh());
    }

    public function delete(GeneralLedger $entity): void
    {
        if ($entity->id() !== null) {
            GeneralLedgerModel::query()->find($entity->id())?->delete();
        }
    }
}
