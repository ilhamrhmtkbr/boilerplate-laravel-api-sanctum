<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\Project\Persistence;

use App\Application\Project\Project\Contracts\ProjectQueryRepositoryInterface;
use App\Infrastructure\Project\Project\Models\ProjectModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Project. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ProjectQueryRepository extends EloquentQueryRepository implements ProjectQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ProjectModel::query();
    }

    /** @param ProjectModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ProjectMapper::toEntity($record);
    }
}
