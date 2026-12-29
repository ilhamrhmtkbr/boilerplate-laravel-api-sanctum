<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockOpname\Persistence;

use App\Application\Inventory\StockOpname\Contracts\StockOpnameQueryRepositoryInterface;
use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Stock Opname. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class StockOpnameQueryRepository extends EloquentQueryRepository implements StockOpnameQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return StockOpnameModel::query();
    }

    /** @param StockOpnameModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return StockOpnameMapper::toEntity($record);
    }
}
