<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Department\Persistence;

use App\Domain\HRM\Department\Entities\Department;
use App\Domain\HRM\Department\Exceptions\DepartmentNotFoundException;
use App\Domain\HRM\Department\Repositories\DepartmentRepositoryInterface;
use App\Infrastructure\HRM\Department\Models\DepartmentModel;

class EloquentDepartmentRepository implements DepartmentRepositoryInterface
{
    public function findById(int $id): ?Department
    {
        $record = DepartmentModel::query()->find($id);

        return $record === null ? null : DepartmentMapper::toEntity($record);
    }

    public function findOrFail(int $id): Department
    {
        return $this->findById($id) ?? throw DepartmentNotFoundException::withId($id);
    }

    public function save(Department $entity): Department
    {
        $record = $entity->id() === null
            ? new DepartmentModel
            : DepartmentModel::query()->find($entity->id())
                ?? throw DepartmentNotFoundException::withId($entity->id());

        $record->fill(DepartmentMapper::toAttributes($entity))->save();

        return DepartmentMapper::toEntity($record->refresh());
    }

    public function delete(Department $entity): void
    {
        if ($entity->id() !== null) {
            DepartmentModel::query()->find($entity->id())?->delete();
        }
    }
}
