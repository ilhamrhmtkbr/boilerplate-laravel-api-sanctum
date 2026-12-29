<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTimesheet\Persistence;

use App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet;
use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;

/** Satu-satunya tempat yang memetakan kolom tabel project_timesheets ke Domain Entity. */
final class ProjectTimesheetMapper
{
    public static function toEntity(ProjectTimesheetModel $record): ProjectTimesheet
    {
        return ProjectTimesheet::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ProjectTimesheet $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
