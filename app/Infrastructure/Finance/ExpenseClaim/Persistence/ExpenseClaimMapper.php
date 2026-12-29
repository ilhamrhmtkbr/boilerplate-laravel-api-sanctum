<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\ExpenseClaim\Persistence;

use App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim;
use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;

/** Satu-satunya tempat yang memetakan kolom tabel expense_claims ke Domain Entity. */
final class ExpenseClaimMapper
{
    public static function toEntity(ExpenseClaimModel $record): ExpenseClaim
    {
        return ExpenseClaim::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ExpenseClaim $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
