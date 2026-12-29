<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockMovement\Services;

use App\Domain\Inventory\StockMovement\Entities\StockMovement;
use App\Domain\Inventory\StockMovement\Repositories\StockMovementRepositoryInterface;

/**
 * Aturan bisnis Stock Movement yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class StockMovementDomainService
{
    public function __construct(
        protected readonly StockMovementRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(StockMovement $entity): void {}

    public function ensureCanUpdate(StockMovement $entity): void {}

    public function ensureCanDelete(StockMovement $entity): void {}
}
