<?php

declare(strict_types=1);

namespace App\Domain\Accounting\GeneralLedger\Services;

use App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger;
use App\Domain\Accounting\GeneralLedger\Repositories\GeneralLedgerRepositoryInterface;

/**
 * Aturan bisnis General Ledger yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class GeneralLedgerDomainService
{
    public function __construct(
        protected readonly GeneralLedgerRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(GeneralLedger $entity): void {}

    public function ensureCanUpdate(GeneralLedger $entity): void {}

    public function ensureCanDelete(GeneralLedger $entity): void {}
}
