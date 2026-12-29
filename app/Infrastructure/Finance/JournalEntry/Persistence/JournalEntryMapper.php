<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\JournalEntry\Persistence;

use App\Domain\Finance\JournalEntry\Entities\JournalEntry;
use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;

/** Satu-satunya tempat yang memetakan kolom tabel journal_entries ke Domain Entity. */
final class JournalEntryMapper
{
    public static function toEntity(JournalEntryModel $record): JournalEntry
    {
        return JournalEntry::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(JournalEntry $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
