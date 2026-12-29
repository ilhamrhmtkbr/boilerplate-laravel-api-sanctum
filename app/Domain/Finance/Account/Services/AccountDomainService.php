<?php

declare(strict_types=1);

namespace App\Domain\Finance\Account\Services;

use App\Domain\Finance\Account\Entities\Account;
use App\Domain\Finance\Account\Repositories\AccountRepositoryInterface;

/**
 * Aturan bisnis Account yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AccountDomainService
{
    public function __construct(
        protected readonly AccountRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Account $entity): void {}

    public function ensureCanUpdate(Account $entity): void {}

    public function ensureCanDelete(Account $entity): void {}
}
