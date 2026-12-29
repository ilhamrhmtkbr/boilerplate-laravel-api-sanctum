<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Leave\Persistence;

use App\Domain\HRM\Leave\Entities\Leave;
use App\Infrastructure\HRM\Leave\Models\LeaveModel;

/** Satu-satunya tempat yang memetakan kolom tabel leaves ke Domain Entity. */
final class LeaveMapper
{
    public static function toEntity(LeaveModel $record): Leave
    {
        return Leave::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Leave $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
