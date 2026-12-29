<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectTask\Persistence;

use App\Application\Project\ProjectTask\Contracts\ProjectTaskQueryRepositoryInterface;
use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Project Task. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ProjectTaskQueryRepository extends EloquentQueryRepository implements ProjectTaskQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ProjectTaskModel::query();
    }

    /** @param ProjectTaskModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ProjectTaskMapper::toEntity($record);
    }
}
