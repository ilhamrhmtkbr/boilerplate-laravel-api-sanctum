<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockAdjustment\Persistence;

use App\Application\Inventory\StockAdjustment\Contracts\StockAdjustmentQueryRepositoryInterface;
use App\Infrastructure\Inventory\StockAdjustment\Models\StockAdjustmentModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Stock Adjustment. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class StockAdjustmentQueryRepository extends EloquentQueryRepository implements StockAdjustmentQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return StockAdjustmentModel::query();
    }

    /** @param StockAdjustmentModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return StockAdjustmentMapper::toEntity($record);
    }
}
