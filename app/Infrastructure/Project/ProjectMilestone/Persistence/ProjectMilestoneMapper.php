<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMilestone\Persistence;

use App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone;
use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;

/** Satu-satunya tempat yang memetakan kolom tabel project_milestones ke Domain Entity. */
final class ProjectMilestoneMapper
{
    public static function toEntity(ProjectMilestoneModel $record): ProjectMilestone
    {
        return ProjectMilestone::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ProjectMilestone $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
