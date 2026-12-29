<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Budget\Persistence;

use App\Domain\Finance\Budget\Entities\Budget;
use App\Infrastructure\Finance\Budget\Models\BudgetModel;

/** Satu-satunya tempat yang memetakan kolom tabel budgets ke Domain Entity. */
final class BudgetMapper
{
    public static function toEntity(BudgetModel $record): Budget
    {
        return Budget::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Budget $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
