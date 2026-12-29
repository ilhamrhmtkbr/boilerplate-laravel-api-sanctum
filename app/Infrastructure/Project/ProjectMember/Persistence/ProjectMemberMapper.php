<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMember\Persistence;

use App\Domain\Project\ProjectMember\Entities\ProjectMember;
use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;

/** Satu-satunya tempat yang memetakan kolom tabel project_members ke Domain Entity. */
final class ProjectMemberMapper
{
    public static function toEntity(ProjectMemberModel $record): ProjectMember
    {
        return ProjectMember::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ProjectMember $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
