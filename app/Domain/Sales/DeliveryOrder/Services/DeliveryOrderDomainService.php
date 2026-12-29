<?php

declare(strict_types=1);

namespace App\Domain\Sales\DeliveryOrder\Services;

use App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder;
use App\Domain\Sales\DeliveryOrder\Repositories\DeliveryOrderRepositoryInterface;

/**
 * Aturan bisnis Delivery Order yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class DeliveryOrderDomainService
{
    public function __construct(
        protected readonly DeliveryOrderRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(DeliveryOrder $entity): void {}

    public function ensureCanUpdate(DeliveryOrder $entity): void {}

    public function ensureCanDelete(DeliveryOrder $entity): void {}
}
