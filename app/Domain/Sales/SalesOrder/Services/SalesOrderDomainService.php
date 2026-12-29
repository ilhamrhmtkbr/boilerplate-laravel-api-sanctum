<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesOrder\Services;

use App\Domain\Sales\SalesOrder\Entities\SalesOrder;
use App\Domain\Sales\SalesOrder\Repositories\SalesOrderRepositoryInterface;

/**
 * Aturan bisnis Sales Order yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class SalesOrderDomainService
{
    public function __construct(
        protected readonly SalesOrderRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(SalesOrder $entity): void {}

    public function ensureCanUpdate(SalesOrder $entity): void {}

    public function ensureCanDelete(SalesOrder $entity): void {}
}
