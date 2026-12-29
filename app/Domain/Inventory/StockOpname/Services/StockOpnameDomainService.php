<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockOpname\Services;

use App\Domain\Inventory\StockOpname\Entities\StockOpname;
use App\Domain\Inventory\StockOpname\Repositories\StockOpnameRepositoryInterface;

/**
 * Aturan bisnis Stock Opname yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class StockOpnameDomainService
{
    public function __construct(
        protected readonly StockOpnameRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(StockOpname $entity): void {}

    public function ensureCanUpdate(StockOpname $entity): void {}

    public function ensureCanDelete(StockOpname $entity): void {}
}
