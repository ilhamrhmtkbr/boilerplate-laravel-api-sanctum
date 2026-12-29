<?php

declare(strict_types=1);

namespace App\Infrastructure\Project\ProjectMember\Persistence;

use App\Application\Project\ProjectMember\Contracts\ProjectMemberQueryRepositoryInterface;
use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Project Member. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ProjectMemberQueryRepository extends EloquentQueryRepository implements ProjectMemberQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ProjectMemberModel::query();
    }

    /** @param ProjectMemberModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ProjectMemberMapper::toEntity($record);
    }
}
