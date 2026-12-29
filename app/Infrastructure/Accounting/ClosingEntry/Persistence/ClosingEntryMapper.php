<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ClosingEntry\Persistence;

use App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry;
use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;

/** Satu-satunya tempat yang memetakan kolom tabel closing_entries ke Domain Entity. */
final class ClosingEntryMapper
{
    public static function toEntity(ClosingEntryModel $record): ClosingEntry
    {
        return ClosingEntry::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ClosingEntry $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
