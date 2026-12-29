<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseReturn\Services;

use App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn;
use App\Domain\Procurement\PurchaseReturn\Repositories\PurchaseReturnRepositoryInterface;

/**
 * Aturan bisnis Purchase Return yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PurchaseReturnDomainService
{
    public function __construct(
        protected readonly PurchaseReturnRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(PurchaseReturn $entity): void {}

    public function ensureCanUpdate(PurchaseReturn $entity): void {}

    public function ensureCanDelete(PurchaseReturn $entity): void {}
}
