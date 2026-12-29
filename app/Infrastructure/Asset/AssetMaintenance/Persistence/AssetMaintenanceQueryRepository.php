<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetMaintenance\Persistence;

use App\Application\Asset\AssetMaintenance\Contracts\AssetMaintenanceQueryRepositoryInterface;
use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Asset Maintenance. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AssetMaintenanceQueryRepository extends EloquentQueryRepository implements AssetMaintenanceQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AssetMaintenanceModel::query();
    }

    /** @param AssetMaintenanceModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AssetMaintenanceMapper::toEntity($record);
    }
}
