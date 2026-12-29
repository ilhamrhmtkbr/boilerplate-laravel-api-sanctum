<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Warehouse\Persistence;

use App\Domain\Inventory\Warehouse\Entities\Warehouse;
use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;

/** Satu-satunya tempat yang memetakan kolom tabel warehouses ke Domain Entity. */
final class WarehouseMapper
{
    public static function toEntity(WarehouseModel $record): Warehouse
    {
        return Warehouse::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Warehouse $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
