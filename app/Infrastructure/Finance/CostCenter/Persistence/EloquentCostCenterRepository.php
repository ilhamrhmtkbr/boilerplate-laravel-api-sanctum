<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\CostCenter\Persistence;

use App\Domain\Finance\CostCenter\Entities\CostCenter;
use App\Domain\Finance\CostCenter\Exceptions\CostCenterNotFoundException;
use App\Domain\Finance\CostCenter\Repositories\CostCenterRepositoryInterface;
use App\Infrastructure\Finance\CostCenter\Models\CostCenterModel;

class EloquentCostCenterRepository implements CostCenterRepositoryInterface
{
    public function findById(int $id): ?CostCenter
    {
        $record = CostCenterModel::query()->find($id);

        return $record === null ? null : CostCenterMapper::toEntity($record);
    }

    public function findOrFail(int $id): CostCenter
    {
        return $this->findById($id) ?? throw CostCenterNotFoundException::withId($id);
    }

    public function save(CostCenter $entity): CostCenter
    {
        $record = $entity->id() === null
            ? new CostCenterModel
            : CostCenterModel::query()->find($entity->id())
                ?? throw CostCenterNotFoundException::withId($entity->id());

        $record->fill(CostCenterMapper::toAttributes($entity))->save();

        return CostCenterMapper::toEntity($record->refresh());
    }

    public function delete(CostCenter $entity): void
    {
        if ($entity->id() !== null) {
            CostCenterModel::query()->find($entity->id())?->delete();
        }
    }
}
