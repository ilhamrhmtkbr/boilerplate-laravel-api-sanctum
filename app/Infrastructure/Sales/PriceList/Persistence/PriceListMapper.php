<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\PriceList\Persistence;

use App\Domain\Sales\PriceList\Entities\PriceList;
use App\Infrastructure\Sales\PriceList\Models\PriceListModel;

/** Satu-satunya tempat yang memetakan kolom tabel price_lists ke Domain Entity. */
final class PriceListMapper
{
    public static function toEntity(PriceListModel $record): PriceList
    {
        return PriceList::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(PriceList $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
