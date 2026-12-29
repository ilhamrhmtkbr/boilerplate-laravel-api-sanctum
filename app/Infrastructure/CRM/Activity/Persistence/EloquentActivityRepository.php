<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Activity\Persistence;

use App\Domain\CRM\Activity\Entities\Activity;
use App\Domain\CRM\Activity\Exceptions\ActivityNotFoundException;
use App\Domain\CRM\Activity\Repositories\ActivityRepositoryInterface;
use App\Infrastructure\CRM\Activity\Models\ActivityModel;

class EloquentActivityRepository implements ActivityRepositoryInterface
{
    public function findById(int $id): ?Activity
    {
        $record = ActivityModel::query()->find($id);

        return $record === null ? null : ActivityMapper::toEntity($record);
    }

    public function findOrFail(int $id): Activity
    {
        return $this->findById($id) ?? throw ActivityNotFoundException::withId($id);
    }

    public function save(Activity $entity): Activity
    {
        $record = $entity->id() === null
            ? new ActivityModel
            : ActivityModel::query()->find($entity->id())
                ?? throw ActivityNotFoundException::withId($entity->id());

        $record->fill(ActivityMapper::toAttributes($entity))->save();

        return ActivityMapper::toEntity($record->refresh());
    }

    public function delete(Activity $entity): void
    {
        if ($entity->id() !== null) {
            ActivityModel::query()->find($entity->id())?->delete();
        }
    }
}
