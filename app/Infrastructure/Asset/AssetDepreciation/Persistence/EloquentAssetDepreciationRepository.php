<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDepreciation\Persistence;

use App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation;
use App\Domain\Asset\AssetDepreciation\Exceptions\AssetDepreciationNotFoundException;
use App\Domain\Asset\AssetDepreciation\Repositories\AssetDepreciationRepositoryInterface;
use App\Infrastructure\Asset\AssetDepreciation\Models\AssetDepreciationModel;

class EloquentAssetDepreciationRepository implements AssetDepreciationRepositoryInterface
{
    public function findById(int $id): ?AssetDepreciation
    {
        $record = AssetDepreciationModel::query()->find($id);

        return $record === null ? null : AssetDepreciationMapper::toEntity($record);
    }

    public function findOrFail(int $id): AssetDepreciation
    {
        return $this->findById($id) ?? throw AssetDepreciationNotFoundException::withId($id);
    }

    public function save(AssetDepreciation $entity): AssetDepreciation
    {
        $record = $entity->id() === null
            ? new AssetDepreciationModel
            : AssetDepreciationModel::query()->find($entity->id())
                ?? throw AssetDepreciationNotFoundException::withId($entity->id());

        $record->fill(AssetDepreciationMapper::toAttributes($entity))->save();

        return AssetDepreciationMapper::toEntity($record->refresh());
    }

    public function delete(AssetDepreciation $entity): void
    {
        if ($entity->id() !== null) {
            AssetDepreciationModel::query()->find($entity->id())?->delete();
        }
    }
}
