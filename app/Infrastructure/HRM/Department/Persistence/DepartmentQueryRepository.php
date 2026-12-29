<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Department\Persistence;

use App\Application\HRM\Department\Contracts\DepartmentQueryRepositoryInterface;
use App\Infrastructure\HRM\Department\Models\DepartmentModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Department. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class DepartmentQueryRepository extends EloquentQueryRepository implements DepartmentQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return DepartmentModel::query();
    }

    /** @param DepartmentModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return DepartmentMapper::toEntity($record);
    }
}
