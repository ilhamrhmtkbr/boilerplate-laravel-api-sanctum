<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Warehouse\Services;

use App\Domain\Inventory\Warehouse\Entities\Warehouse;
use App\Domain\Inventory\Warehouse\Repositories\WarehouseRepositoryInterface;

/**
 * Aturan bisnis Warehouse yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class WarehouseDomainService
{
    public function __construct(
        protected readonly WarehouseRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Warehouse $entity): void {}

    public function ensureCanUpdate(Warehouse $entity): void {}

    public function ensureCanDelete(Warehouse $entity): void {}
}
