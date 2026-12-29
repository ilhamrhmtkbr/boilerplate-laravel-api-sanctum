<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\ProductCategory\Persistence;

use App\Application\Inventory\ProductCategory\Contracts\ProductCategoryQueryRepositoryInterface;
use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Product Category. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ProductCategoryQueryRepository extends EloquentQueryRepository implements ProductCategoryQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ProductCategoryModel::query();
    }

    /** @param ProductCategoryModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ProductCategoryMapper::toEntity($record);
    }
}
