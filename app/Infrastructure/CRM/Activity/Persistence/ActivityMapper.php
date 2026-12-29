<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Activity\Persistence;

use App\Domain\CRM\Activity\Entities\Activity;
use App\Infrastructure\CRM\Activity\Models\ActivityModel;

/** Satu-satunya tempat yang memetakan kolom tabel activities ke Domain Entity. */
final class ActivityMapper
{
    public static function toEntity(ActivityModel $record): Activity
    {
        return Activity::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Activity $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
