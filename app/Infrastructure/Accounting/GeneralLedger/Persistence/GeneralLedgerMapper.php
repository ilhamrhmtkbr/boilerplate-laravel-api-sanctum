<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\GeneralLedger\Persistence;

use App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger;
use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;

/** Satu-satunya tempat yang memetakan kolom tabel general_ledgers ke Domain Entity. */
final class GeneralLedgerMapper
{
    public static function toEntity(GeneralLedgerModel $record): GeneralLedger
    {
        return GeneralLedger::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(GeneralLedger $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
