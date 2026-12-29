<?php

declare(strict_types=1);

namespace App\Domain\HRM\Employee\Services;

use App\Domain\HRM\Employee\Entities\Employee;
use App\Domain\HRM\Employee\Repositories\EmployeeRepositoryInterface;

/**
 * Aturan bisnis Employee yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class EmployeeDomainService
{
    public function __construct(
        protected readonly EmployeeRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Employee $entity): void {}

    public function ensureCanUpdate(Employee $entity): void {}

    public function ensureCanDelete(Employee $entity): void {}
}
