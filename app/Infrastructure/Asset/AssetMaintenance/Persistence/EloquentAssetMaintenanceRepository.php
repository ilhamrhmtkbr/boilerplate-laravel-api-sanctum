<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetMaintenance\Persistence;

use App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance;
use App\Domain\Asset\AssetMaintenance\Exceptions\AssetMaintenanceNotFoundException;
use App\Domain\Asset\AssetMaintenance\Repositories\AssetMaintenanceRepositoryInterface;
use App\Infrastructure\Asset\AssetMaintenance\Models\AssetMaintenanceModel;

class EloquentAssetMaintenanceRepository implements AssetMaintenanceRepositoryInterface
{
    public function findById(int $id): ?AssetMaintenance
    {
        $record = AssetMaintenanceModel::query()->find($id);

        return $record === null ? null : AssetMaintenanceMapper::toEntity($record);
    }

    public function findOrFail(int $id): AssetMaintenance
    {
        return $this->findById($id) ?? throw AssetMaintenanceNotFoundException::withId($id);
    }

    public function save(AssetMaintenance $entity): AssetMaintenance
    {
        $record = $entity->id() === null
            ? new AssetMaintenanceModel
            : AssetMaintenanceModel::query()->find($entity->id())
                ?? throw AssetMaintenanceNotFoundException::withId($entity->id());

        $record->fill(AssetMaintenanceMapper::toAttributes($entity))->save();

        return AssetMaintenanceMapper::toEntity($record->refresh());
    }

    public function delete(AssetMaintenance $entity): void
    {
        if ($entity->id() !== null) {
            AssetMaintenanceModel::query()->find($entity->id())?->delete();
        }
    }
}
