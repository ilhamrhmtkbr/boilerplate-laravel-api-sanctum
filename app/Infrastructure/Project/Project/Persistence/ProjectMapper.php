<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\Project\Persistence;

use App\Domain\Project\Project\Entities\Project;
use App\Infrastructure\Project\Project\Models\ProjectModel;

/** Satu-satunya tempat yang memetakan kolom tabel projects ke Domain Entity. */
final class ProjectMapper
{
    public static function toEntity(ProjectModel $record): Project
    {
        return Project::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Project $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
