<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Position\Persistence;

use App\Application\HRM\Position\Contracts\PositionQueryRepositoryInterface;
use App\Infrastructure\HRM\Position\Models\PositionModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Position. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PositionQueryRepository extends EloquentQueryRepository implements PositionQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PositionModel::query();
    }

    /** @param PositionModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PositionMapper::toEntity($record);
    }
}
