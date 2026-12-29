<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseRequest\Persistence;

use App\Application\Procurement\PurchaseRequest\Contracts\PurchaseRequestQueryRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Purchase Request. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PurchaseRequestQueryRepository extends EloquentQueryRepository implements PurchaseRequestQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PurchaseRequestModel::query();
    }

    /** @param PurchaseRequestModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PurchaseRequestMapper::toEntity($record);
    }
}
