<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\FollowUp\Persistence;

use App\Domain\CRM\FollowUp\Entities\FollowUp;
use App\Domain\CRM\FollowUp\Exceptions\FollowUpNotFoundException;
use App\Domain\CRM\FollowUp\Repositories\FollowUpRepositoryInterface;
use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;

class EloquentFollowUpRepository implements FollowUpRepositoryInterface
{
    public function findById(int $id): ?FollowUp
    {
        $record = FollowUpModel::query()->find($id);

        return $record === null ? null : FollowUpMapper::toEntity($record);
    }

    public function findOrFail(int $id): FollowUp
    {
        return $this->findById($id) ?? throw FollowUpNotFoundException::withId($id);
    }

    public function save(FollowUp $entity): FollowUp
    {
        $record = $entity->id() === null
            ? new FollowUpModel
            : FollowUpModel::query()->find($entity->id())
                ?? throw FollowUpNotFoundException::withId($entity->id());

        $record->fill(FollowUpMapper::toAttributes($entity))->save();

        return FollowUpMapper::toEntity($record->refresh());
    }

    public function delete(FollowUp $entity): void
    {
        if ($entity->id() !== null) {
            FollowUpModel::query()->find($entity->id())?->delete();
        }
    }
}
