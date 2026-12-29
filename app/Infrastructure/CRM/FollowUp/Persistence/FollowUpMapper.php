<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\FollowUp\Persistence;

use App\Domain\CRM\FollowUp\Entities\FollowUp;
use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;

/** Satu-satunya tempat yang memetakan kolom tabel follow_ups ke Domain Entity. */
final class FollowUpMapper
{
    public static function toEntity(FollowUpModel $record): FollowUp
    {
        return FollowUp::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(FollowUp $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
