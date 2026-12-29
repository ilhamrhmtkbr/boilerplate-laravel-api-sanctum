<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\Asset\Persistence;

use App\Domain\Asset\Asset\Entities\Asset;
use App\Infrastructure\Asset\Asset\Models\AssetModel;

/** Satu-satunya tempat yang memetakan kolom tabel assets ke Domain Entity. */
final class AssetMapper
{
    public static function toEntity(AssetModel $record): Asset
    {
        return Asset::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Asset $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
