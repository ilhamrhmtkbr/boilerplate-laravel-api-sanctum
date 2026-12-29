<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrder\Persistence;

use App\Domain\Sales\SalesOrder\Entities\SalesOrder;
use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;

/** Satu-satunya tempat yang memetakan kolom tabel sales_orders ke Domain Entity. */
final class SalesOrderMapper
{
    public static function toEntity(SalesOrderModel $record): SalesOrder
    {
        return SalesOrder::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(SalesOrder $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
