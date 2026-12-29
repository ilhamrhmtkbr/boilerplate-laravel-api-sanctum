<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\Asset\Persistence;

use App\Domain\Asset\Asset\Entities\Asset;
use App\Domain\Asset\Asset\Exceptions\AssetNotFoundException;
use App\Domain\Asset\Asset\Repositories\AssetRepositoryInterface;
use App\Infrastructure\Asset\Asset\Models\AssetModel;

class EloquentAssetRepository implements AssetRepositoryInterface
{
    public function findById(int $id): ?Asset
    {
        $record = AssetModel::query()->find($id);

        return $record === null ? null : AssetMapper::toEntity($record);
    }

    public function findOrFail(int $id): Asset
    {
        return $this->findById($id) ?? throw AssetNotFoundException::withId($id);
    }

    public function save(Asset $entity): Asset
    {
        $record = $entity->id() === null
            ? new AssetModel
            : AssetModel::query()->find($entity->id())
                ?? throw AssetNotFoundException::withId($entity->id());

        $record->fill(AssetMapper::toAttributes($entity))->save();

        return AssetMapper::toEntity($record->refresh());
    }

    public function delete(Asset $entity): void
    {
        if ($entity->id() !== null) {
            AssetModel::query()->find($entity->id())?->delete();
        }
    }
}
