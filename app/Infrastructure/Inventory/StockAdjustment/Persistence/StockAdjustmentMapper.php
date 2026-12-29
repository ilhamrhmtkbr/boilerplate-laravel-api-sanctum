<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockAdjustment\Persistence;

use App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment;
use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;

/** Satu-satunya tempat yang memetakan kolom tabel stock_adjustments ke Domain Entity. */
final class StockAdjustmentMapper
{
    public static function toEntity(StockAdjustmentModel $record): StockAdjustment
    {
        return StockAdjustment::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(StockAdjustment $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
