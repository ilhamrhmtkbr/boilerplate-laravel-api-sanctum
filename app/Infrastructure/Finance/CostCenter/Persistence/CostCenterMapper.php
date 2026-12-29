<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\CostCenter\Persistence;

use App\Domain\Finance\CostCenter\Entities\CostCenter;
use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;

/** Satu-satunya tempat yang memetakan kolom tabel cost_centers ke Domain Entity. */
final class CostCenterMapper
{
    public static function toEntity(CostCenterModel $record): CostCenter
    {
        return CostCenter::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(CostCenter $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
