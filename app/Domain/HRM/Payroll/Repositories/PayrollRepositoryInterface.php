<?php

declare(strict_types=1);

namespace App\Domain\HRM\Payroll\Repositories;

use App\Domain\HRM\Payroll\Entities\Payroll;
use App\Domain\HRM\Payroll\Exceptions\PayrollNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PayrollRepositoryInterface
{
    public function findById(int $id): ?Payroll;

    /** @throws PayrollNotFoundException */
    public function findOrFail(int $id): Payroll;

    public function save(Payroll $entity): Payroll;

    public function delete(Payroll $entity): void;
}
