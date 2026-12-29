<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payroll\Persistence;

use App\Domain\HRM\Payroll\Entities\Payroll;
use App\Domain\HRM\Payroll\Exceptions\PayrollNotFoundException;
use App\Domain\HRM\Payroll\Repositories\PayrollRepositoryInterface;
use App\Infrastructure\HRM\Payroll\Models\PayrollModel;

class EloquentPayrollRepository implements PayrollRepositoryInterface
{
    public function findById(int $id): ?Payroll
    {
        $record = PayrollModel::query()->find($id);

        return $record === null ? null : PayrollMapper::toEntity($record);
    }

    public function findOrFail(int $id): Payroll
    {
        return $this->findById($id) ?? throw PayrollNotFoundException::withId($id);
    }

    public function save(Payroll $entity): Payroll
    {
        $record = $entity->id() === null
            ? new PayrollModel
            : PayrollModel::query()->find($entity->id())
                ?? throw PayrollNotFoundException::withId($entity->id());

        $record->fill(PayrollMapper::toAttributes($entity))->save();

        return PayrollMapper::toEntity($record->refresh());
    }

    public function delete(Payroll $entity): void
    {
        if ($entity->id() !== null) {
            PayrollModel::query()->find($entity->id())?->delete();
        }
    }
}
