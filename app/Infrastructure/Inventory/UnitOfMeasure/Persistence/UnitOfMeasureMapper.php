<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\UnitOfMeasure\Persistence;

use App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure;
use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;

/** Satu-satunya tempat yang memetakan kolom tabel unit_of_measures ke Domain Entity. */
final class UnitOfMeasureMapper
{
    public static function toEntity(UnitOfMeasureModel $record): UnitOfMeasure
    {
        return UnitOfMeasure::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(UnitOfMeasure $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
