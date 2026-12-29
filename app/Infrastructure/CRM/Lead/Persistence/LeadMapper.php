<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Lead\Persistence;

use App\Domain\CRM\Lead\Entities\Lead;
use App\Infrastructure\CRM\Lead\Models\LeadModel;

/** Satu-satunya tempat yang memetakan kolom tabel leads ke Domain Entity. */
final class LeadMapper
{
    public static function toEntity(LeadModel $record): Lead
    {
        return Lead::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Lead $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
