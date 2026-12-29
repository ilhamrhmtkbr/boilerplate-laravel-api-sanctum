<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Currency\Persistence;

use App\Domain\Finance\Currency\Entities\Currency;
use App\Infrastructure\Finance\Currency\Models\CurrencyModel;

/** Satu-satunya tempat yang memetakan kolom tabel currencies ke Domain Entity. */
final class CurrencyMapper
{
    public static function toEntity(CurrencyModel $record): Currency
    {
        return Currency::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Currency $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
