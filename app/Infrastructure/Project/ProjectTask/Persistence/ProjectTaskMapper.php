<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTask\Persistence;

use App\Domain\Project\ProjectTask\Entities\ProjectTask;
use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;

/** Satu-satunya tempat yang memetakan kolom tabel project_tasks ke Domain Entity. */
final class ProjectTaskMapper
{
    public static function toEntity(ProjectTaskModel $record): ProjectTask
    {
        return ProjectTask::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ProjectTask $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
