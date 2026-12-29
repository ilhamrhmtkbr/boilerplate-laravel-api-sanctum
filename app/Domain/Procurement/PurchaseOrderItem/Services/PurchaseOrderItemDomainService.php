<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseOrderItem\Services;

use App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem;
use App\Domain\Procurement\PurchaseOrderItem\Repositories\PurchaseOrderItemRepositoryInterface;

/**
 * Aturan bisnis Purchase Order Item yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PurchaseOrderItemDomainService
{
    public function __construct(
        protected readonly PurchaseOrderItemRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(PurchaseOrderItem $entity): void {}

    public function ensureCanUpdate(PurchaseOrderItem $entity): void {}

    public function ensureCanDelete(PurchaseOrderItem $entity): void {}
}
