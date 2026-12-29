<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMember\Persistence;

use App\Domain\Project\ProjectMember\Entities\ProjectMember;
use App\Domain\Project\ProjectMember\Exceptions\ProjectMemberNotFoundException;
use App\Domain\Project\ProjectMember\Repositories\ProjectMemberRepositoryInterface;
use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;

class EloquentProjectMemberRepository implements ProjectMemberRepositoryInterface
{
    public function findById(int $id): ?ProjectMember
    {
        $record = ProjectMemberModel::query()->find($id);

        return $record === null ? null : ProjectMemberMapper::toEntity($record);
    }

    public function findOrFail(int $id): ProjectMember
    {
        return $this->findById($id) ?? throw ProjectMemberNotFoundException::withId($id);
    }

    public function save(ProjectMember $entity): ProjectMember
    {
        $record = $entity->id() === null
            ? new ProjectMemberModel
            : ProjectMemberModel::query()->find($entity->id())
                ?? throw ProjectMemberNotFoundException::withId($entity->id());

        $record->fill(ProjectMemberMapper::toAttributes($entity))->save();

        return ProjectMemberMapper::toEntity($record->refresh());
    }

    public function delete(ProjectMember $entity): void
    {
        if ($entity->id() !== null) {
            ProjectMemberModel::query()->find($entity->id())?->delete();
        }
    }
}
