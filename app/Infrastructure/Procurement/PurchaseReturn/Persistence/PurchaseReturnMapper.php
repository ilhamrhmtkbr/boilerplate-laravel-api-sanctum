<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseReturn\Persistence;

use App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn;
use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;

/** Satu-satunya tempat yang memetakan kolom tabel purchase_returns ke Domain Entity. */
final class PurchaseReturnMapper
{
    public static function toEntity(PurchaseReturnModel $record): PurchaseReturn
    {
        return PurchaseReturn::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(PurchaseReturn $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
