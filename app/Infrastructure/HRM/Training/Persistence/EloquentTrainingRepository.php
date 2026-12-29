<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Training\Persistence;

use App\Domain\HRM\Training\Entities\Training;
use App\Domain\HRM\Training\Exceptions\TrainingNotFoundException;
use App\Domain\HRM\Training\Repositories\TrainingRepositoryInterface;
use App\Infrastructure\HRM\Training\Models\TrainingModel;

class EloquentTrainingRepository implements TrainingRepositoryInterface
{
    public function findById(int $id): ?Training
    {
        $record = TrainingModel::query()->find($id);

        return $record === null ? null : TrainingMapper::toEntity($record);
    }

    public function findOrFail(int $id): Training
    {
        return $this->findById($id) ?? throw TrainingNotFoundException::withId($id);
    }

    public function save(Training $entity): Training
    {
        $record = $entity->id() === null
            ? new TrainingModel
            : TrainingModel::query()->find($entity->id())
                ?? throw TrainingNotFoundException::withId($entity->id());

        $record->fill(TrainingMapper::toAttributes($entity))->save();

        return TrainingMapper::toEntity($record->refresh());
    }

    public function delete(Training $entity): void
    {
        if ($entity->id() !== null) {
            TrainingModel::query()->find($entity->id())?->delete();
        }
    }
}
