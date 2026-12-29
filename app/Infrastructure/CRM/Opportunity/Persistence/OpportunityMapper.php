<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Opportunity\Persistence;

use App\Domain\CRM\Opportunity\Entities\Opportunity;
use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;

/** Satu-satunya tempat yang memetakan kolom tabel opportunities ke Domain Entity. */
final class OpportunityMapper
{
    public static function toEntity(OpportunityModel $record): Opportunity
    {
        return Opportunity::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Opportunity $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
