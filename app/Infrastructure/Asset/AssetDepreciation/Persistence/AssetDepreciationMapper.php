<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDepreciation\Persistence;

use App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation;
use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;

/** Satu-satunya tempat yang memetakan kolom tabel asset_depreciations ke Domain Entity. */
final class AssetDepreciationMapper
{
    public static function toEntity(AssetDepreciationModel $record): AssetDepreciation
    {
        return AssetDepreciation::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(AssetDepreciation $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
