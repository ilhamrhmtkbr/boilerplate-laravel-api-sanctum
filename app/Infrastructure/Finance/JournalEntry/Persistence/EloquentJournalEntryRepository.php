<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\JournalEntry\Persistence;

use App\Domain\Finance\JournalEntry\Entities\JournalEntry;
use App\Domain\Finance\JournalEntry\Exceptions\JournalEntryNotFoundException;
use App\Domain\Finance\JournalEntry\Repositories\JournalEntryRepositoryInterface;
use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;

class EloquentJournalEntryRepository implements JournalEntryRepositoryInterface
{
    public function findById(int $id): ?JournalEntry
    {
        $record = JournalEntryModel::query()->find($id);

        return $record === null ? null : JournalEntryMapper::toEntity($record);
    }

    public function findOrFail(int $id): JournalEntry
    {
        return $this->findById($id) ?? throw JournalEntryNotFoundException::withId($id);
    }

    public function save(JournalEntry $entity): JournalEntry
    {
        $record = $entity->id() === null
            ? new JournalEntryModel
            : JournalEntryModel::query()->find($entity->id())
                ?? throw JournalEntryNotFoundException::withId($entity->id());

        $record->fill(JournalEntryMapper::toAttributes($entity))->save();

        return JournalEntryMapper::toEntity($record->refresh());
    }

    public function delete(JournalEntry $entity): void
    {
        if ($entity->id() !== null) {
            JournalEntryModel::query()->find($entity->id())?->delete();
        }
    }
}
