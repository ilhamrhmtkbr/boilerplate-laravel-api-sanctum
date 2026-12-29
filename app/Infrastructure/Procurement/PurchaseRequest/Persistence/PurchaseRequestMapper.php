<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseRequest\Persistence;

use App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest;
use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;

/** Satu-satunya tempat yang memetakan kolom tabel purchase_requests ke Domain Entity. */
final class PurchaseRequestMapper
{
    public static function toEntity(PurchaseRequestModel $record): PurchaseRequest
    {
        return PurchaseRequest::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(PurchaseRequest $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
