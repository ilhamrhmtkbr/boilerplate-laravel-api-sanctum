<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\UnitOfMeasure\Persistence;

use App\Application\Inventory\UnitOfMeasure\Contracts\UnitOfMeasureQueryRepositoryInterface;
use App\Infrastructure\Inventory\UnitOfMeasure\Models\UnitOfMeasureModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Unit Of Measure. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class UnitOfMeasureQueryRepository extends EloquentQueryRepository implements UnitOfMeasureQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return UnitOfMeasureModel::query();
    }

    /** @param UnitOfMeasureModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return UnitOfMeasureMapper::toEntity($record);
    }
}
