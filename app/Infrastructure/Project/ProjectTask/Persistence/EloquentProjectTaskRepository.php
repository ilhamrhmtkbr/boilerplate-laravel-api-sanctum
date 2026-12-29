<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTask\Persistence;

use App\Domain\Project\ProjectTask\Entities\ProjectTask;
use App\Domain\Project\ProjectTask\Exceptions\ProjectTaskNotFoundException;
use App\Domain\Project\ProjectTask\Repositories\ProjectTaskRepositoryInterface;
use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;

class EloquentProjectTaskRepository implements ProjectTaskRepositoryInterface
{
    public function findById(int $id): ?ProjectTask
    {
        $record = ProjectTaskModel::query()->find($id);

        return $record === null ? null : ProjectTaskMapper::toEntity($record);
    }

    public function findOrFail(int $id): ProjectTask
    {
        return $this->findById($id) ?? throw ProjectTaskNotFoundException::withId($id);
    }

    public function save(ProjectTask $entity): ProjectTask
    {
        $record = $entity->id() === null
            ? new ProjectTaskModel
            : ProjectTaskModel::query()->find($entity->id())
                ?? throw ProjectTaskNotFoundException::withId($entity->id());

        $record->fill(ProjectTaskMapper::toAttributes($entity))->save();

        return ProjectTaskMapper::toEntity($record->refresh());
    }

    public function delete(ProjectTask $entity): void
    {
        if ($entity->id() !== null) {
            ProjectTaskModel::query()->find($entity->id())?->delete();
        }
    }
}
