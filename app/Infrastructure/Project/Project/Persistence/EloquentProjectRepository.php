<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\Project\Persistence;

use App\Domain\Project\Project\Entities\Project;
use App\Domain\Project\Project\Exceptions\ProjectNotFoundException;
use App\Domain\Project\Project\Repositories\ProjectRepositoryInterface;
use App\Infrastructure\Project\Project\Models\ProjectModel;

class EloquentProjectRepository implements ProjectRepositoryInterface
{
    public function findById(int $id): ?Project
    {
        $record = ProjectModel::query()->find($id);

        return $record === null ? null : ProjectMapper::toEntity($record);
    }

    public function findOrFail(int $id): Project
    {
        return $this->findById($id) ?? throw ProjectNotFoundException::withId($id);
    }

    public function save(Project $entity): Project
    {
        $record = $entity->id() === null
            ? new ProjectModel
            : ProjectModel::query()->find($entity->id())
                ?? throw ProjectNotFoundException::withId($entity->id());

        $record->fill(ProjectMapper::toAttributes($entity))->save();

        return ProjectMapper::toEntity($record->refresh());
    }

    public function delete(Project $entity): void
    {
        if ($entity->id() !== null) {
            ProjectModel::query()->find($entity->id())?->delete();
        }
    }
}
