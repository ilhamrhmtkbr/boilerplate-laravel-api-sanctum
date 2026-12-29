<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\TrialBalance\Persistence;

use App\Domain\Accounting\TrialBalance\Entities\TrialBalance;
use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;

/** Satu-satunya tempat yang memetakan kolom tabel trial_balances ke Domain Entity. */
final class TrialBalanceMapper
{
    public static function toEntity(TrialBalanceModel $record): TrialBalance
    {
        return TrialBalance::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(TrialBalance $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
