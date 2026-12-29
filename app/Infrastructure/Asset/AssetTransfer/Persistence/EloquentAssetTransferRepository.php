<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetTransfer\Persistence;

use App\Domain\Asset\AssetTransfer\Entities\AssetTransfer;
use App\Domain\Asset\AssetTransfer\Exceptions\AssetTransferNotFoundException;
use App\Domain\Asset\AssetTransfer\Repositories\AssetTransferRepositoryInterface;
use App\Infrastructure\Asset\AssetTransfer\Models\AssetTransferModel;

class EloquentAssetTransferRepository implements AssetTransferRepositoryInterface
{
    public function findById(int $id): ?AssetTransfer
    {
        $record = AssetTransferModel::query()->find($id);

        return $record === null ? null : AssetTransferMapper::toEntity($record);
    }

    public function findOrFail(int $id): AssetTransfer
    {
        return $this->findById($id) ?? throw AssetTransferNotFoundException::withId($id);
    }

    public function save(AssetTransfer $entity): AssetTransfer
    {
        $record = $entity->id() === null
            ? new AssetTransferModel
            : AssetTransferModel::query()->find($entity->id())
                ?? throw AssetTransferNotFoundException::withId($entity->id());

        $record->fill(AssetTransferMapper::toAttributes($entity))->save();

        return AssetTransferMapper::toEntity($record->refresh());
    }

    public function delete(AssetTransfer $entity): void
    {
        if ($entity->id() !== null) {
            AssetTransferModel::query()->find($entity->id())?->delete();
        }
    }
}
