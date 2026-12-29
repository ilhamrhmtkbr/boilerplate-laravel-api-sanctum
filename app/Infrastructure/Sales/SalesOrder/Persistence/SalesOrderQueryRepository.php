<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesOrder\Persistence;

use App\Application\Sales\SalesOrder\Contracts\SalesOrderQueryRepositoryInterface;
use App\Infrastructure\Sales\SalesOrder\Models\SalesOrderModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Sales Order. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class SalesOrderQueryRepository extends EloquentQueryRepository implements SalesOrderQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return SalesOrderModel::query();
    }

    /** @param SalesOrderModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return SalesOrderMapper::toEntity($record);
    }
}
