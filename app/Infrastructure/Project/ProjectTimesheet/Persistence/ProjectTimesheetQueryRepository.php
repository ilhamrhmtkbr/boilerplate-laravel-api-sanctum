<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTimesheet\Persistence;

use App\Application\Project\ProjectTimesheet\Contracts\ProjectTimesheetQueryRepositoryInterface;
use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Project Timesheet. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ProjectTimesheetQueryRepository extends EloquentQueryRepository implements ProjectTimesheetQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ProjectTimesheetModel::query();
    }

    /** @param ProjectTimesheetModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ProjectTimesheetMapper::toEntity($record);
    }
}
