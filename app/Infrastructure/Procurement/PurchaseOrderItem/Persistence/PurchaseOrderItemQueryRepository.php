<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrderItem\Persistence;

use App\Application\Procurement\PurchaseOrderItem\Contracts\PurchaseOrderItemQueryRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Purchase Order Item. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PurchaseOrderItemQueryRepository extends EloquentQueryRepository implements PurchaseOrderItemQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PurchaseOrderItemModel::query();
    }

    /** @param PurchaseOrderItemModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PurchaseOrderItemMapper::toEntity($record);
    }
}
