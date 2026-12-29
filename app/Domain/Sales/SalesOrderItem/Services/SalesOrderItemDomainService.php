<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesOrderItem\Services;

use App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem;
use App\Domain\Sales\SalesOrderItem\Repositories\SalesOrderItemRepositoryInterface;

/**
 * Aturan bisnis Sales Order Item yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class SalesOrderItemDomainService
{
    public function __construct(
        protected readonly SalesOrderItemRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(SalesOrderItem $entity): void {}

    public function ensureCanUpdate(SalesOrderItem $entity): void {}

    public function ensureCanDelete(SalesOrderItem $entity): void {}
}
