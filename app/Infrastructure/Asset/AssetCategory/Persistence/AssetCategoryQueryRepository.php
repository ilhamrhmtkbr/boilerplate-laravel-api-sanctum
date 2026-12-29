<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetCategory\Persistence;

use App\Application\Asset\AssetCategory\Contracts\AssetCategoryQueryRepositoryInterface;
use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Asset Category. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AssetCategoryQueryRepository extends EloquentQueryRepository implements AssetCategoryQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AssetCategoryModel::query();
    }

    /** @param AssetCategoryModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AssetCategoryMapper::toEntity($record);
    }
}
