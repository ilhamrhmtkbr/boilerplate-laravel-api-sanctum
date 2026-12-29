<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetMaintenance\Persistence;

use App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance;
use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;

/** Satu-satunya tempat yang memetakan kolom tabel asset_maintenances ke Domain Entity. */
final class AssetMaintenanceMapper
{
    public static function toEntity(AssetMaintenanceModel $record): AssetMaintenance
    {
        return AssetMaintenance::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(AssetMaintenance $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
