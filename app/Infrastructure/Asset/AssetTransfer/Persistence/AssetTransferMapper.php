<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetTransfer\Persistence;

use App\Domain\Asset\AssetTransfer\Entities\AssetTransfer;
use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;

/** Satu-satunya tempat yang memetakan kolom tabel asset_transfers ke Domain Entity. */
final class AssetTransferMapper
{
    public static function toEntity(AssetTransferModel $record): AssetTransfer
    {
        return AssetTransfer::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(AssetTransfer $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
