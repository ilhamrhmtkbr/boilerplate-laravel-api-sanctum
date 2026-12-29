<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDisposal\Persistence;

use App\Domain\Asset\AssetDisposal\Entities\AssetDisposal;
use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;

/** Satu-satunya tempat yang memetakan kolom tabel asset_disposals ke Domain Entity. */
final class AssetDisposalMapper
{
    public static function toEntity(AssetDisposalModel $record): AssetDisposal
    {
        return AssetDisposal::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(AssetDisposal $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
