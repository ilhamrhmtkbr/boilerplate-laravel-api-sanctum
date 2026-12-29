<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Contract\Persistence;

use App\Domain\HRM\Contract\Entities\Contract;
use App\Infrastructure\HRM\Contract\Models\ContractModel;

/** Satu-satunya tempat yang memetakan kolom tabel contracts ke Domain Entity. */
final class ContractMapper
{
    public static function toEntity(ContractModel $record): Contract
    {
        return Contract::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Contract $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
