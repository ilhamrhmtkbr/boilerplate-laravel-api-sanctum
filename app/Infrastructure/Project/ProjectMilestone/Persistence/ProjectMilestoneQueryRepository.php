<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMilestone\Persistence;

use App\Application\Project\ProjectMilestone\Contracts\ProjectMilestoneQueryRepositoryInterface;
use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Project Milestone. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ProjectMilestoneQueryRepository extends EloquentQueryRepository implements ProjectMilestoneQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ProjectMilestoneModel::query();
    }

    /** @param ProjectMilestoneModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ProjectMilestoneMapper::toEntity($record);
    }
}
