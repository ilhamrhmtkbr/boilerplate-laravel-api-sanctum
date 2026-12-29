<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Training\Persistence;

use App\Domain\HRM\Training\Entities\Training;
use App\Infrastructure\HRM\Training\Models\TrainingModel;

/** Satu-satunya tempat yang memetakan kolom tabel trainings ke Domain Entity. */
final class TrainingMapper
{
    public static function toEntity(TrainingModel $record): Training
    {
        return Training::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Training $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
