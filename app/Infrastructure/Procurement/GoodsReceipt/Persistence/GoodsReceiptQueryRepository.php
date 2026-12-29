<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\GoodsReceipt\Persistence;

use App\Application\Procurement\GoodsReceipt\Contracts\GoodsReceiptQueryRepositoryInterface;
use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Goods Receipt. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class GoodsReceiptQueryRepository extends EloquentQueryRepository implements GoodsReceiptQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return GoodsReceiptModel::query();
    }

    /** @param GoodsReceiptModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return GoodsReceiptMapper::toEntity($record);
    }
}
