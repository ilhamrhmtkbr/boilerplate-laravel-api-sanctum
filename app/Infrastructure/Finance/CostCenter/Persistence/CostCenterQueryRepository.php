<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\CostCenter\Persistence;

use App\Application\Finance\CostCenter\Contracts\CostCenterQueryRepositoryInterface;
use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Cost Center. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class CostCenterQueryRepository extends EloquentQueryRepository implements CostCenterQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return CostCenterModel::query();
    }

    /** @param CostCenterModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return CostCenterMapper::toEntity($record);
    }
}
