<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Department\Persistence;

use App\Domain\HRM\Department\Entities\Department;
use App\Infrastructure\HRM\Department\Models\DepartmentModel;

/** Satu-satunya tempat yang memetakan kolom tabel departments ke Domain Entity. */
final class DepartmentMapper
{
    public static function toEntity(DepartmentModel $record): Department
    {
        return Department::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Department $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
