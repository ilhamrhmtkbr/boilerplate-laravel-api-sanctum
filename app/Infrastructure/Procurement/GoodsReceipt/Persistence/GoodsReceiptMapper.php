<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\GoodsReceipt\Persistence;

use App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt;
use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;

/** Satu-satunya tempat yang memetakan kolom tabel goods_receipts ke Domain Entity. */
final class GoodsReceiptMapper
{
    public static function toEntity(GoodsReceiptModel $record): GoodsReceipt
    {
        return GoodsReceipt::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(GoodsReceipt $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
