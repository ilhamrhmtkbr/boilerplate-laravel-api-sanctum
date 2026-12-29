<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Campaign\Persistence;

use App\Domain\CRM\Campaign\Entities\Campaign;
use App\Infrastructure\CRM\Campaign\Models\CampaignModel;

/** Satu-satunya tempat yang memetakan kolom tabel campaigns ke Domain Entity. */
final class CampaignMapper
{
    public static function toEntity(CampaignModel $record): Campaign
    {
        return Campaign::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Campaign $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
