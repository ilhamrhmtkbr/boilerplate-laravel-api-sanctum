<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDepreciation\Persistence;

use App\Application\Asset\AssetDepreciation\Contracts\AssetDepreciationQueryRepositoryInterface;
use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Asset Depreciation. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AssetDepreciationQueryRepository extends EloquentQueryRepository implements AssetDepreciationQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AssetDepreciationModel::query();
    }

    /** @param AssetDepreciationModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AssetDepreciationMapper::toEntity($record);
    }
}
