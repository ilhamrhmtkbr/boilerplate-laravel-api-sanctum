<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\TaxRate\Persistence;

use App\Domain\Finance\TaxRate\Entities\TaxRate;
use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;

/** Satu-satunya tempat yang memetakan kolom tabel tax_rates ke Domain Entity. */
final class TaxRateMapper
{
    public static function toEntity(TaxRateModel $record): TaxRate
    {
        return TaxRate::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(TaxRate $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
