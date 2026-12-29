<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDisposal\Persistence;

use App\Application\Asset\AssetDisposal\Contracts\AssetDisposalQueryRepositoryInterface;
use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Asset Disposal. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AssetDisposalQueryRepository extends EloquentQueryRepository implements AssetDisposalQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AssetDisposalModel::query();
    }

    /** @param AssetDisposalModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AssetDisposalMapper::toEntity($record);
    }
}
