<?php

declare(strict_types=1);

namespace App\Domain\HRM\Payslip\Repositories;

use App\Domain\HRM\Payslip\Entities\Payslip;
use App\Domain\HRM\Payslip\Exceptions\PayslipNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PayslipRepositoryInterface
{
    public function findById(int $id): ?Payslip;

    /** @throws PayslipNotFoundException */
    public function findOrFail(int $id): Payslip;

    public function save(Payslip $entity): Payslip;

    public function delete(Payslip $entity): void;
}
