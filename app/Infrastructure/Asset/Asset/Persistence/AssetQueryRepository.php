<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\Asset\Persistence;

use App\Application\Asset\Asset\Contracts\AssetQueryRepositoryInterface;
use App\Infrastructure\Asset\Asset\Models\AssetModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Asset. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AssetQueryRepository extends EloquentQueryRepository implements AssetQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AssetModel::query();
    }

    /** @param AssetModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AssetMapper::toEntity($record);
    }
}
