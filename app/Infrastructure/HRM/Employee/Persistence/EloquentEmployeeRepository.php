<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Employee\Persistence;

use App\Domain\HRM\Employee\Entities\Employee;
use App\Domain\HRM\Employee\Exceptions\EmployeeNotFoundException;
use App\Domain\HRM\Employee\Repositories\EmployeeRepositoryInterface;
use App\Infrastructure\HRM\Employee\Models\EmployeeModel;

class EloquentEmployeeRepository implements EmployeeRepositoryInterface
{
    public function findById(int $id): ?Employee
    {
        $record = EmployeeModel::query()->find($id);

        return $record === null ? null : EmployeeMapper::toEntity($record);
    }

    public function findOrFail(int $id): Employee
    {
        return $this->findById($id) ?? throw EmployeeNotFoundException::withId($id);
    }

    public function save(Employee $entity): Employee
    {
        $record = $entity->id() === null
            ? new EmployeeModel
            : EmployeeModel::query()->find($entity->id())
                ?? throw EmployeeNotFoundException::withId($entity->id());

        $record->fill(EmployeeMapper::toAttributes($entity))->save();

        return EmployeeMapper::toEntity($record->refresh());
    }

    public function delete(Employee $entity): void
    {
        if ($entity->id() !== null) {
            EmployeeModel::query()->find($entity->id())?->delete();
        }
    }
}
