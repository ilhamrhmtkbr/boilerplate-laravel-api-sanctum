<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetCategory\Persistence;

use App\Domain\Asset\AssetCategory\Entities\AssetCategory;
use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;

/** Satu-satunya tempat yang memetakan kolom tabel asset_categories ke Domain Entity. */
final class AssetCategoryMapper
{
    public static function toEntity(AssetCategoryModel $record): AssetCategory
    {
        return AssetCategory::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(AssetCategory $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
