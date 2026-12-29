<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Payment\Persistence;

use App\Domain\Finance\Payment\Entities\Payment;
use App\Infrastructure\Finance\Payment\Models\PaymentModel;

/** Satu-satunya tempat yang memetakan kolom tabel payments ke Domain Entity. */
final class PaymentMapper
{
    public static function toEntity(PaymentModel $record): Payment
    {
        return Payment::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Payment $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
