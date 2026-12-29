<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDisposal\Persistence;

use App\Domain\Asset\AssetDisposal\Entities\AssetDisposal;
use App\Domain\Asset\AssetDisposal\Exceptions\AssetDisposalNotFoundException;
use App\Domain\Asset\AssetDisposal\Repositories\AssetDisposalRepositoryInterface;
use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;

class EloquentAssetDisposalRepository implements AssetDisposalRepositoryInterface
{
    public function findById(int $id): ?AssetDisposal
    {
        $record = AssetDisposalModel::query()->find($id);

        return $record === null ? null : AssetDisposalMapper::toEntity($record);
    }

    public function findOrFail(int $id): AssetDisposal
    {
        return $this->findById($id) ?? throw AssetDisposalNotFoundException::withId($id);
    }

    public function save(AssetDisposal $entity): AssetDisposal
    {
        $record = $entity->id() === null
            ? new AssetDisposalModel
            : AssetDisposalModel::query()->find($entity->id())
                ?? throw AssetDisposalNotFoundException::withId($entity->id());

        $record->fill(AssetDisposalMapper::toAttributes($entity))->save();

        return AssetDisposalMapper::toEntity($record->refresh());
    }

    public function delete(AssetDisposal $entity): void
    {
        if ($entity->id() !== null) {
            AssetDisposalModel::query()->find($entity->id())?->delete();
        }
    }
}
