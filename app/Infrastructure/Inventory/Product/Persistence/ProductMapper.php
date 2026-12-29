<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Product\Persistence;

use App\Domain\Inventory\Product\Entities\Product;
use App\Infrastructure\Inventory\Product\Models\ProductModel;

/** Satu-satunya tempat yang memetakan kolom tabel products ke Domain Entity. */
final class ProductMapper
{
    public static function toEntity(ProductModel $record): Product
    {
        return Product::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Product $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
