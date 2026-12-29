<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesReturn\Services;

use App\Domain\Sales\SalesReturn\Entities\SalesReturn;
use App\Domain\Sales\SalesReturn\Repositories\SalesReturnRepositoryInterface;

/**
 * Aturan bisnis Sales Return yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class SalesReturnDomainService
{
    public function __construct(
        protected readonly SalesReturnRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(SalesReturn $entity): void {}

    public function ensureCanUpdate(SalesReturn $entity): void {}

    public function ensureCanDelete(SalesReturn $entity): void {}
}
