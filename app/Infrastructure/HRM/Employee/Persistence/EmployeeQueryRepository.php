<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Employee\Persistence;

use App\Application\HRM\Employee\Contracts\EmployeeQueryRepositoryInterface;
use App\Infrastructure\HRM\Employee\Models\EmployeeModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Employee. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class EmployeeQueryRepository extends EloquentQueryRepository implements EmployeeQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return EmployeeModel::query();
    }

    /** @param EmployeeModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return EmployeeMapper::toEntity($record);
    }
}
