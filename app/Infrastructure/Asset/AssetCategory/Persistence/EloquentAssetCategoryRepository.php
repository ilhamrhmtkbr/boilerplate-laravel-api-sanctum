<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetCategory\Persistence;

use App\Domain\Asset\AssetCategory\Entities\AssetCategory;
use App\Domain\Asset\AssetCategory\Exceptions\AssetCategoryNotFoundException;
use App\Domain\Asset\AssetCategory\Repositories\AssetCategoryRepositoryInterface;
use App\Infrastructure\Asset\AssetCategory\Models\AssetCategoryModel;

class EloquentAssetCategoryRepository implements AssetCategoryRepositoryInterface
{
    public function findById(int $id): ?AssetCategory
    {
        $record = AssetCategoryModel::query()->find($id);

        return $record === null ? null : AssetCategoryMapper::toEntity($record);
    }

    public function findOrFail(int $id): AssetCategory
    {
        return $this->findById($id) ?? throw AssetCategoryNotFoundException::withId($id);
    }

    public function save(AssetCategory $entity): AssetCategory
    {
        $record = $entity->id() === null
            ? new AssetCategoryModel
            : AssetCategoryModel::query()->find($entity->id())
                ?? throw AssetCategoryNotFoundException::withId($entity->id());

        $record->fill(AssetCategoryMapper::toAttributes($entity))->save();

        return AssetCategoryMapper::toEntity($record->refresh());
    }

    public function delete(AssetCategory $entity): void
    {
        if ($entity->id() !== null) {
            AssetCategoryModel::query()->find($entity->id())?->delete();
        }
    }
}
