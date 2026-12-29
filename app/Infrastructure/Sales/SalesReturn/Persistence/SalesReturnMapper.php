<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesReturn\Persistence;

use App\Domain\Sales\SalesReturn\Entities\SalesReturn;
use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;

/** Satu-satunya tempat yang memetakan kolom tabel sales_returns ke Domain Entity. */
final class SalesReturnMapper
{
    public static function toEntity(SalesReturnModel $record): SalesReturn
    {
        return SalesReturn::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(SalesReturn $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
