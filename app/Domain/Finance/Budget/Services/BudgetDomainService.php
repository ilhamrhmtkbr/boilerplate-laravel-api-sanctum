<?php

declare(strict_types=1);

namespace App\Domain\Finance\Budget\Services;

use App\Domain\Finance\Budget\Entities\Budget;
use App\Domain\Finance\Budget\Repositories\BudgetRepositoryInterface;

/**
 * Aturan bisnis Budget yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class BudgetDomainService
{
    public function __construct(
        protected readonly BudgetRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Budget $entity): void {}

    public function ensureCanUpdate(Budget $entity): void {}

    public function ensureCanDelete(Budget $entity): void {}
}
