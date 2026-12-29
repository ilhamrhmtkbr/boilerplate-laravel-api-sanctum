<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\DeliveryOrder\Persistence;

use App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder;
use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;

/** Satu-satunya tempat yang memetakan kolom tabel delivery_orders ke Domain Entity. */
final class DeliveryOrderMapper
{
    public static function toEntity(DeliveryOrderModel $record): DeliveryOrder
    {
        return DeliveryOrder::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(DeliveryOrder $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
