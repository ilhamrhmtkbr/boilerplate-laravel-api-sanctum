<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payslip\Persistence;

use App\Domain\HRM\Payslip\Entities\Payslip;
use App\Domain\HRM\Payslip\Exceptions\PayslipNotFoundException;
use App\Domain\HRM\Payslip\Repositories\PayslipRepositoryInterface;
use App\Infrastructure\HRM\Payslip\Models\PayslipModel;

class EloquentPayslipRepository implements PayslipRepositoryInterface
{
    public function findById(int $id): ?Payslip
    {
        $record = PayslipModel::query()->find($id);

        return $record === null ? null : PayslipMapper::toEntity($record);
    }

    public function findOrFail(int $id): Payslip
    {
        return $this->findById($id) ?? throw PayslipNotFoundException::withId($id);
    }

    public function save(Payslip $entity): Payslip
    {
        $record = $entity->id() === null
            ? new PayslipModel
            : PayslipModel::query()->find($entity->id())
                ?? throw PayslipNotFoundException::withId($entity->id());

        $record->fill(PayslipMapper::toAttributes($entity))->save();

        return PayslipMapper::toEntity($record->refresh());
    }

    public function delete(Payslip $entity): void
    {
        if ($entity->id() !== null) {
            PayslipModel::query()->find($entity->id())?->delete();
        }
    }
}
