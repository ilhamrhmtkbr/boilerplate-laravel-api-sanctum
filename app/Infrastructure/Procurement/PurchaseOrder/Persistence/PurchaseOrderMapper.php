<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrder\Persistence;

use App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder;
use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;

/** Satu-satunya tempat yang memetakan kolom tabel purchase_orders ke Domain Entity. */
final class PurchaseOrderMapper
{
    public static function toEntity(PurchaseOrderModel $record): PurchaseOrder
    {
        return PurchaseOrder::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(PurchaseOrder $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
