<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Customer\Persistence;

use App\Domain\Sales\Customer\Entities\Customer;
use App\Infrastructure\Sales\Customer\Models\CustomerModel;

/** Satu-satunya tempat yang memetakan kolom tabel customers ke Domain Entity. */
final class CustomerMapper
{
    public static function toEntity(CustomerModel $record): Customer
    {
        return Customer::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Customer $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
