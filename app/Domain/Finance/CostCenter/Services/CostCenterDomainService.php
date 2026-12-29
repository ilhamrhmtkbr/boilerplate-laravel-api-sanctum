<?php

declare(strict_types=1);

namespace App\Domain\Finance\CostCenter\Services;

use App\Domain\Finance\CostCenter\Entities\CostCenter;
use App\Domain\Finance\CostCenter\Repositories\CostCenterRepositoryInterface;

/**
 * Aturan bisnis Cost Center yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class CostCenterDomainService
{
    public function __construct(
        protected readonly CostCenterRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(CostCenter $entity): void {}

    public function ensureCanUpdate(CostCenter $entity): void {}

    public function ensureCanDelete(CostCenter $entity): void {}
}
