<?php

declare(strict_types=1);

namespace App\Domain\HRM\Department\Services;

use App\Domain\HRM\Department\Entities\Department;
use App\Domain\HRM\Department\Repositories\DepartmentRepositoryInterface;

/**
 * Aturan bisnis Department yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class DepartmentDomainService
{
    public function __construct(
        protected readonly DepartmentRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Department $entity): void {}

    public function ensureCanUpdate(Department $entity): void {}

    public function ensureCanDelete(Department $entity): void {}
}
