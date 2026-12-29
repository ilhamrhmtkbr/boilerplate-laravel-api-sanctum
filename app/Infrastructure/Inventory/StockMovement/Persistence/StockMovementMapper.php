<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockMovement\Persistence;

use App\Domain\Inventory\StockMovement\Entities\StockMovement;
use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;

/** Satu-satunya tempat yang memetakan kolom tabel stock_movements ke Domain Entity. */
final class StockMovementMapper
{
    public static function toEntity(StockMovementModel $record): StockMovement
    {
        return StockMovement::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(StockMovement $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
