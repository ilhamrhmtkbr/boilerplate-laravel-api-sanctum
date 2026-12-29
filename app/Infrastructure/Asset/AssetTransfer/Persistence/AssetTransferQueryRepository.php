<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetTransfer\Persistence;

use App\Application\Asset\AssetTransfer\Contracts\AssetTransferQueryRepositoryInterface;
use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Asset Transfer. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AssetTransferQueryRepository extends EloquentQueryRepository implements AssetTransferQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AssetTransferModel::query();
    }

    /** @param AssetTransferModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AssetTransferMapper::toEntity($record);
    }
}
