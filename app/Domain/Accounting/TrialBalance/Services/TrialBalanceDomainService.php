<?php

declare(strict_types=1);

namespace App\Domain\Accounting\TrialBalance\Services;

use App\Domain\Accounting\TrialBalance\Entities\TrialBalance;
use App\Domain\Accounting\TrialBalance\Repositories\TrialBalanceRepositoryInterface;

/**
 * Aturan bisnis Trial Balance yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class TrialBalanceDomainService
{
    public function __construct(
        protected readonly TrialBalanceRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(TrialBalance $entity): void {}

    public function ensureCanUpdate(TrialBalance $entity): void {}

    public function ensureCanDelete(TrialBalance $entity): void {}
}
