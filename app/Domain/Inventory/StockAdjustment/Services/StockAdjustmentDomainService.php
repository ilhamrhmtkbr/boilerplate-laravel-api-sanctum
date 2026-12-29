<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockAdjustment\Services;

use App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment;
use App\Domain\Inventory\StockAdjustment\Repositories\StockAdjustmentRepositoryInterface;

/**
 * Aturan bisnis Stock Adjustment yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class StockAdjustmentDomainService
{
    public function __construct(
        protected readonly StockAdjustmentRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(StockAdjustment $entity): void {}

    public function ensureCanUpdate(StockAdjustment $entity): void {}

    public function ensureCanDelete(StockAdjustment $entity): void {}
}
