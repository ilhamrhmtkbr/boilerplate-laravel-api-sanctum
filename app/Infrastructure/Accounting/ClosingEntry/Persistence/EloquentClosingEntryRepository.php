<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ClosingEntry\Persistence;

use App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry;
use App\Domain\Accounting\ClosingEntry\Exceptions\ClosingEntryNotFoundException;
use App\Domain\Accounting\ClosingEntry\Repositories\ClosingEntryRepositoryInterface;
use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;

class EloquentClosingEntryRepository implements ClosingEntryRepositoryInterface
{
    public function findById(int $id): ?ClosingEntry
    {
        $record = ClosingEntryModel::query()->find($id);

        return $record === null ? null : ClosingEntryMapper::toEntity($record);
    }

    public function findOrFail(int $id): ClosingEntry
    {
        return $this->findById($id) ?? throw ClosingEntryNotFoundException::withId($id);
    }

    public function save(ClosingEntry $entity): ClosingEntry
    {
        $record = $entity->id() === null
            ? new ClosingEntryModel
            : ClosingEntryModel::query()->find($entity->id())
                ?? throw ClosingEntryNotFoundException::withId($entity->id());

        $record->fill(ClosingEntryMapper::toAttributes($entity))->save();

        return ClosingEntryMapper::toEntity($record->refresh());
    }

    public function delete(ClosingEntry $entity): void
    {
        if ($entity->id() !== null) {
            ClosingEntryModel::query()->find($entity->id())?->delete();
        }
    }
}
