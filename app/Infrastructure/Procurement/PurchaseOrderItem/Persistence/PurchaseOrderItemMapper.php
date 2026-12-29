<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrderItem\Persistence;

use App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem;
use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;

/** Satu-satunya tempat yang memetakan kolom tabel purchase_order_items ke Domain Entity. */
final class PurchaseOrderItemMapper
{
    public static function toEntity(PurchaseOrderItemModel $record): PurchaseOrderItem
    {
        return PurchaseOrderItem::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(PurchaseOrderItem $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
