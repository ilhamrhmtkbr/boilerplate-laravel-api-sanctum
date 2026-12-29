<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrder\Persistence;

use App\Application\Procurement\PurchaseOrder\Contracts\PurchaseOrderQueryRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Purchase Order. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PurchaseOrderQueryRepository extends EloquentQueryRepository implements PurchaseOrderQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PurchaseOrderModel::query();
    }

    /** @param PurchaseOrderModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PurchaseOrderMapper::toEntity($record);
    }
}
