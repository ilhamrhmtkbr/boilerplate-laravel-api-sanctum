<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\VendorEvaluation\Persistence;

use App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation;
use App\Domain\Procurement\VendorEvaluation\Exceptions\VendorEvaluationNotFoundException;
use App\Domain\Procurement\VendorEvaluation\Repositories\VendorEvaluationRepositoryInterface;
use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;

class EloquentVendorEvaluationRepository implements VendorEvaluationRepositoryInterface
{
    public function findById(int $id): ?VendorEvaluation
    {
        $record = VendorEvaluationModel::query()->find($id);

        return $record === null ? null : VendorEvaluationMapper::toEntity($record);
    }

    public function findOrFail(int $id): VendorEvaluation
    {
        return $this->findById($id) ?? throw VendorEvaluationNotFoundException::withId($id);
    }

    public function save(VendorEvaluation $entity): VendorEvaluation
    {
        $record = $entity->id() === null
            ? new VendorEvaluationModel
            : VendorEvaluationModel::query()->find($entity->id())
                ?? throw VendorEvaluationNotFoundException::withId($entity->id());

        $record->fill(VendorEvaluationMapper::toAttributes($entity))->save();

        return VendorEvaluationMapper::toEntity($record->refresh());
    }

    public function delete(VendorEvaluation $entity): void
    {
        if ($entity->id() !== null) {
            VendorEvaluationModel::query()->find($entity->id())?->delete();
        }
    }
}
