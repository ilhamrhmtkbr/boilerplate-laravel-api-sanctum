<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\BankAccount\Persistence;

use App\Domain\Finance\BankAccount\Entities\BankAccount;
use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;

/** Satu-satunya tempat yang memetakan kolom tabel bank_accounts ke Domain Entity. */
final class BankAccountMapper
{
    public static function toEntity(BankAccountModel $record): BankAccount
    {
        return BankAccount::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(BankAccount $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
