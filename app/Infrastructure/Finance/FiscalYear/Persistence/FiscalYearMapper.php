<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\FiscalYear\Persistence;

use App\Domain\Finance\FiscalYear\Entities\FiscalYear;
use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;

/** Satu-satunya tempat yang memetakan kolom tabel fiscal_years ke Domain Entity. */
final class FiscalYearMapper
{
    public static function toEntity(FiscalYearModel $record): FiscalYear
    {
        return FiscalYear::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(FiscalYear $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
