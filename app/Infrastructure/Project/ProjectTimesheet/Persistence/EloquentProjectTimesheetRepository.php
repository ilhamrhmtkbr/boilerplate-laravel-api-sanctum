<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTimesheet\Persistence;

use App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet;
use App\Domain\Project\ProjectTimesheet\Exceptions\ProjectTimesheetNotFoundException;
use App\Domain\Project\ProjectTimesheet\Repositories\ProjectTimesheetRepositoryInterface;
use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;

class EloquentProjectTimesheetRepository implements ProjectTimesheetRepositoryInterface
{
    public function findById(int $id): ?ProjectTimesheet
    {
        $record = ProjectTimesheetModel::query()->find($id);

        return $record === null ? null : ProjectTimesheetMapper::toEntity($record);
    }

    public function findOrFail(int $id): ProjectTimesheet
    {
        return $this->findById($id) ?? throw ProjectTimesheetNotFoundException::withId($id);
    }

    public function save(ProjectTimesheet $entity): ProjectTimesheet
    {
        $record = $entity->id() === null
            ? new ProjectTimesheetModel
            : ProjectTimesheetModel::query()->find($entity->id())
                ?? throw ProjectTimesheetNotFoundException::withId($entity->id());

        $record->fill(ProjectTimesheetMapper::toAttributes($entity))->save();

        return ProjectTimesheetMapper::toEntity($record->refresh());
    }

    public function delete(ProjectTimesheet $entity): void
    {
        if ($entity->id() !== null) {
            ProjectTimesheetModel::query()->find($entity->id())?->delete();
        }
    }
}
