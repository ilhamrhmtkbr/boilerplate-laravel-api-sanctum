<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Product\Persistence;

use App\Application\Inventory\Product\Contracts\ProductQueryRepositoryInterface;
use App\Infrastructure\Inventory\Product\Models\ProductModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Product. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ProductQueryRepository extends EloquentQueryRepository implements ProductQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ProductModel::query();
    }

    /** @param ProductModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ProductMapper::toEntity($record);
    }
}
