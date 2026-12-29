<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Warehouse\Persistence;

use App\Application\Inventory\Warehouse\Contracts\WarehouseQueryRepositoryInterface;
use App\Infrastructure\Inventory\Warehouse\Models\WarehouseModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Warehouse. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class WarehouseQueryRepository extends EloquentQueryRepository implements WarehouseQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return WarehouseModel::query();
    }

    /** @param WarehouseModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return WarehouseMapper::toEntity($record);
    }
}
