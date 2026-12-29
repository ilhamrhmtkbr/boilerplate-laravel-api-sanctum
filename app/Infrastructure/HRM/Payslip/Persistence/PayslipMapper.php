<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payslip\Persistence;

use App\Domain\HRM\Payslip\Entities\Payslip;
use App\Infrastructure\HRM\Payslip\Models\PayslipModel;

/** Satu-satunya tempat yang memetakan kolom tabel payslips ke Domain Entity. */
final class PayslipMapper
{
    public static function toEntity(PayslipModel $record): Payslip
    {
        return Payslip::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Payslip $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
