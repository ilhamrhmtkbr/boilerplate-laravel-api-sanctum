<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrderItem\Persistence;

use App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem;
use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;

/** Satu-satunya tempat yang memetakan kolom tabel sales_order_items ke Domain Entity. */
final class SalesOrderItemMapper
{
    public static function toEntity(SalesOrderItemModel $record): SalesOrderItem
    {
        return SalesOrderItem::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(SalesOrderItem $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
