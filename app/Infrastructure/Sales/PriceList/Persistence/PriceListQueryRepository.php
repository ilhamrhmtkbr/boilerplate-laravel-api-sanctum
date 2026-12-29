<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\PriceList\Persistence;

use App\Application\Sales\PriceList\Contracts\PriceListQueryRepositoryInterface;
use App\Infrastructure\Sales\PriceList\Models\PriceListModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Price List. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PriceListQueryRepository extends EloquentQueryRepository implements PriceListQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PriceListModel::query();
    }

    /** @param PriceListModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PriceListMapper::toEntity($record);
    }
}
