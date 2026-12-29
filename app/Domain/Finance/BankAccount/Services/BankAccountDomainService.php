<?php

declare(strict_types=1);

namespace App\Domain\Finance\BankAccount\Services;

use App\Domain\Finance\BankAccount\Entities\BankAccount;
use App\Domain\Finance\BankAccount\Repositories\BankAccountRepositoryInterface;

/**
 * Aturan bisnis Bank Account yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class BankAccountDomainService
{
    public function __construct(
        protected readonly BankAccountRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(BankAccount $entity): void {}

    public function ensureCanUpdate(BankAccount $entity): void {}

    public function ensureCanDelete(BankAccount $entity): void {}
}
