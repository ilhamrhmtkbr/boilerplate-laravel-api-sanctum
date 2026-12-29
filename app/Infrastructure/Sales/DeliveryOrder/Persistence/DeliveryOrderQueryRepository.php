<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\DeliveryOrder\Persistence;

use App\Application\Sales\DeliveryOrder\Contracts\DeliveryOrderQueryRepositoryInterface;
use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Delivery Order. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class DeliveryOrderQueryRepository extends EloquentQueryRepository implements DeliveryOrderQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return DeliveryOrderModel::query();
    }

    /** @param DeliveryOrderModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return DeliveryOrderMapper::toEntity($record);
    }
}
