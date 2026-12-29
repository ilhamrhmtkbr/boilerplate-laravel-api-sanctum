<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseReturn\Persistence;

use App\Application\Procurement\PurchaseReturn\Contracts\PurchaseReturnQueryRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Purchase Return. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PurchaseReturnQueryRepository extends EloquentQueryRepository implements PurchaseReturnQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PurchaseReturnModel::query();
    }

    /** @param PurchaseReturnModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PurchaseReturnMapper::toEntity($record);
    }
}
