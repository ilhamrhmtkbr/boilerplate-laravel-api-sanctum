<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockMovement\Persistence;

use App\Application\Inventory\StockMovement\Contracts\StockMovementQueryRepositoryInterface;
use App\Infrastructure\Inventory\StockMovement\Models\StockMovementModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Stock Movement. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class StockMovementQueryRepository extends EloquentQueryRepository implements StockMovementQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return StockMovementModel::query();
    }

    /** @param StockMovementModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return StockMovementMapper::toEntity($record);
    }
}
