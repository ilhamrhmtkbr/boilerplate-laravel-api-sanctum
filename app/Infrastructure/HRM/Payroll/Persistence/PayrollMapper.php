<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payroll\Persistence;

use App\Domain\HRM\Payroll\Entities\Payroll;
use App\Infrastructure\HRM\Payroll\Models\PayrollModel;

/** Satu-satunya tempat yang memetakan kolom tabel payrolls ke Domain Entity. */
final class PayrollMapper
{
    public static function toEntity(PayrollModel $record): Payroll
    {
        return Payroll::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Payroll $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
