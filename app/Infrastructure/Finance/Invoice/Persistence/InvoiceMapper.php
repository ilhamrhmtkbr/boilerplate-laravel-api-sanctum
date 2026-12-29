<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Invoice\Persistence;

use App\Domain\Finance\Invoice\Entities\Invoice;
use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;

/** Satu-satunya tempat yang memetakan kolom tabel invoices ke Domain Entity. */
final class InvoiceMapper
{
    public static function toEntity(InvoiceModel $record): Invoice
    {
        return Invoice::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Invoice $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
