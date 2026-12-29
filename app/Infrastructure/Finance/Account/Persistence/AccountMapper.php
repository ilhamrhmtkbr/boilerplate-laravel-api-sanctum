<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Account\Persistence;

use App\Domain\Finance\Account\Entities\Account;
use App\Infrastructure\Finance\Account\Models\AccountModel;

/** Satu-satunya tempat yang memetakan kolom tabel accounts ke Domain Entity. */
final class AccountMapper
{
    public static function toEntity(AccountModel $record): Account
    {
        return Account::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Account $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
