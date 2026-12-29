<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\Vendor\Persistence;

use App\Domain\Procurement\Vendor\Entities\Vendor;
use App\Infrastructure\Procurement\Vendor\Models\VendorModel;

/** Satu-satunya tempat yang memetakan kolom tabel vendors ke Domain Entity. */
final class VendorMapper
{
    public static function toEntity(VendorModel $record): Vendor
    {
        return Vendor::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Vendor $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
