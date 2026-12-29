<?php

declare(strict_types=1);

namespace App\Domain\HRM\Payroll\Services;

use App\Domain\HRM\Payroll\Entities\Payroll;
use App\Domain\HRM\Payroll\Repositories\PayrollRepositoryInterface;

/**
 * Aturan bisnis Payroll yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PayrollDomainService
{
    public function __construct(
        protected readonly PayrollRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Payroll $entity): void {}

    public function ensureCanUpdate(Payroll $entity): void {}

    public function ensureCanDelete(Payroll $entity): void {}
}
