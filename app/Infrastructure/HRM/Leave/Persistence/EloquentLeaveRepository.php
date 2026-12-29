<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Leave\Persistence;

use App\Domain\HRM\Leave\Entities\Leave;
use App\Domain\HRM\Leave\Exceptions\LeaveNotFoundException;
use App\Domain\HRM\Leave\Repositories\LeaveRepositoryInterface;
use App\Infrastructure\HRM\Leave\Models\LeaveModel;

class EloquentLeaveRepository implements LeaveRepositoryInterface
{
    public function findById(int $id): ?Leave
    {
        $record = LeaveModel::query()->find($id);

        return $record === null ? null : LeaveMapper::toEntity($record);
    }

    public function findOrFail(int $id): Leave
    {
        return $this->findById($id) ?? throw LeaveNotFoundException::withId($id);
    }

    public function save(Leave $entity): Leave
    {
        $record = $entity->id() === null
            ? new LeaveModel
            : LeaveModel::query()->find($entity->id())
                ?? throw LeaveNotFoundException::withId($entity->id());

        $record->fill(LeaveMapper::toAttributes($entity))->save();

        return LeaveMapper::toEntity($record->refresh());
    }

    public function delete(Leave $entity): void
    {
        if ($entity->id() !== null) {
            LeaveModel::query()->find($entity->id())?->delete();
        }
    }
}
