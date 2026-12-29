<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\ProductCategory\Persistence;

use App\Domain\Inventory\ProductCategory\Entities\ProductCategory;
use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;

/** Satu-satunya tempat yang memetakan kolom tabel product_categories ke Domain Entity. */
final class ProductCategoryMapper
{
    public static function toEntity(ProductCategoryModel $record): ProductCategory
    {
        return ProductCategory::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ProductCategory $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
