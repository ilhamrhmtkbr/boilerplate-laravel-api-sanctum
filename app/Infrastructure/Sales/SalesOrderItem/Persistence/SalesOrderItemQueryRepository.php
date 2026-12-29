<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrderItem\Persistence;

use App\Application\Sales\SalesOrderItem\Contracts\SalesOrderItemQueryRepositoryInterface;
use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Sales Order Item. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class SalesOrderItemQueryRepository extends EloquentQueryRepository implements SalesOrderItemQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return SalesOrderItemModel::query();
    }

    /** @param SalesOrderItemModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return SalesOrderItemMapper::toEntity($record);
    }
}
