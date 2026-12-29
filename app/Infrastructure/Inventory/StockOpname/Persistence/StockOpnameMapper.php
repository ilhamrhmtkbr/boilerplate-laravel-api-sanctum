<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockOpname\Persistence;

use App\Domain\Inventory\StockOpname\Entities\StockOpname;
use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;

/** Satu-satunya tempat yang memetakan kolom tabel stock_opnames ke Domain Entity. */
final class StockOpnameMapper
{
    public static function toEntity(StockOpnameModel $record): StockOpname
    {
        return StockOpname::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(StockOpname $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
