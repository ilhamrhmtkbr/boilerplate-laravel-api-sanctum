<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMilestone\Persistence;

use App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone;
use App\Domain\Project\ProjectMilestone\Exceptions\ProjectMilestoneNotFoundException;
use App\Domain\Project\ProjectMilestone\Repositories\ProjectMilestoneRepositoryInterface;
use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;

class EloquentProjectMilestoneRepository implements ProjectMilestoneRepositoryInterface
{
    public function findById(int $id): ?ProjectMilestone
    {
        $record = ProjectMilestoneModel::query()->find($id);

        return $record === null ? null : ProjectMilestoneMapper::toEntity($record);
    }

    public function findOrFail(int $id): ProjectMilestone
    {
        return $this->findById($id) ?? throw ProjectMilestoneNotFoundException::withId($id);
    }

    public function save(ProjectMilestone $entity): ProjectMilestone
    {
        $record = $entity->id() === null
            ? new ProjectMilestoneModel
            : ProjectMilestoneModel::query()->find($entity->id())
                ?? throw ProjectMilestoneNotFoundException::withId($entity->id());

        $record->fill(ProjectMilestoneMapper::toAttributes($entity))->save();

        return ProjectMilestoneMapper::toEntity($record->refresh());
    }

    public function delete(ProjectMilestone $entity): void
    {
        if ($entity->id() !== null) {
            ProjectMilestoneModel::query()->find($entity->id())?->delete();
        }
    }
}
