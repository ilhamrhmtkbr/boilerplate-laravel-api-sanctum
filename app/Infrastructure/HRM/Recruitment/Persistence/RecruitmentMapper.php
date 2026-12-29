<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Recruitment\Persistence;

use App\Domain\HRM\Recruitment\Entities\Recruitment;
use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;

/** Satu-satunya tempat yang memetakan kolom tabel recruitments ke Domain Entity. */
final class RecruitmentMapper
{
    public static function toEntity(RecruitmentModel $record): Recruitment
    {
        return Recruitment::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Recruitment $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
