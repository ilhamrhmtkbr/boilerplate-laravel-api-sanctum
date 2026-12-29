<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Quotation\Persistence;

use App\Domain\Sales\Quotation\Entities\Quotation;
use App\Infrastructure\Sales\Quotation\Models\QuotationModel;

/** Satu-satunya tempat yang memetakan kolom tabel quotations ke Domain Entity. */
final class QuotationMapper
{
    public static function toEntity(QuotationModel $record): Quotation
    {
        return Quotation::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Quotation $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
