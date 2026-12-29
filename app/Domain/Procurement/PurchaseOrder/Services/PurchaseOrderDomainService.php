<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseOrder\Services;

use App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder;
use App\Domain\Procurement\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;

/**
 * Aturan bisnis Purchase Order yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PurchaseOrderDomainService
{
    public function __construct(
        protected readonly PurchaseOrderRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(PurchaseOrder $entity): void {}

    public function ensureCanUpdate(PurchaseOrder $entity): void {}

    public function ensureCanDelete(PurchaseOrder $entity): void {}
}
