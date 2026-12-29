<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Employee\Persistence;

use App\Domain\HRM\Employee\Entities\Employee;
use App\Infrastructure\HRM\Employee\Models\EmployeeModel;

/** Satu-satunya tempat yang memetakan kolom tabel employees ke Domain Entity. */
final class EmployeeMapper
{
    public static function toEntity(EmployeeModel $record): Employee
    {
        return Employee::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Employee $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
