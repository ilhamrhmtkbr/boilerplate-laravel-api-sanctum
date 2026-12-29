<?php

declare(strict_types=1);

namespace App\Domain\Finance\ExpenseClaim\Services;

use App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim;
use App\Domain\Finance\ExpenseClaim\Repositories\ExpenseClaimRepositoryInterface;

/**
 * Aturan bisnis Expense Claim yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ExpenseClaimDomainService
{
    public function __construct(
        protected readonly ExpenseClaimRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ExpenseClaim $entity): void {}

    public function ensureCanUpdate(ExpenseClaim $entity): void {}

    public function ensureCanDelete(ExpenseClaim $entity): void {}
}
