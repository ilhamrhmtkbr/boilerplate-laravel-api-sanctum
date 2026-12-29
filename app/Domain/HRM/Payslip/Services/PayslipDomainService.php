<?php

declare(strict_types=1);

namespace App\Domain\HRM\Payslip\Services;

use App\Domain\HRM\Payslip\Entities\Payslip;
use App\Domain\HRM\Payslip\Repositories\PayslipRepositoryInterface;

/**
 * Aturan bisnis Payslip yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PayslipDomainService
{
    public function __construct(
        protected readonly PayslipRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Payslip $entity): void {}

    public function ensureCanUpdate(Payslip $entity): void {}

    public function ensureCanDelete(Payslip $entity): void {}
}
