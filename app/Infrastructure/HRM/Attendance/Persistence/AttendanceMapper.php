<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Attendance\Persistence;

use App\Domain\HRM\Attendance\Entities\Attendance;
use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;

/** Satu-satunya tempat yang memetakan kolom tabel attendances ke Domain Entity. */
final class AttendanceMapper
{
    public static function toEntity(AttendanceModel $record): Attendance
    {
        return Attendance::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Attendance $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
